<?php
ob_start();
session_start();
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/conexao.php';

try {
    if (empty($_SESSION['admin_autenticado']) || $_SESSION['admin_autenticado'] !== true) {
        ob_clean();
        http_response_code(403);
        echo json_encode(['sucesso' => false, 'mensagem' => 'Sessão expirada. Faça login novamente.']);
        exit;
    }

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        ob_clean();
        http_response_code(405);
        echo json_encode(['sucesso' => false, 'mensagem' => 'Método inválido.']);
        exit;
    }

    if (empty($_POST) && empty($_FILES) && ($_SERVER['CONTENT_LENGTH'] ?? 0) > 0) {
        ob_clean();
        http_response_code(413);
        echo json_encode(['sucesso' => false, 'mensagem' => 'O arquivo enviado ultrapassa o limite permitido pelo servidor.']);
        exit;
    }

    $acao = trim($_POST['acao'] ?? 'salvar_documento');

    // =========================================================
    // 1. SALVAR INFORMAÇÕES INSTITUCIONAIS DA PÁGINA
    // =========================================================
    if ($acao === 'salvar_config') {
        $stmt = $pdo->prepare("
            INSERT INTO site_transparencia_config (
                id, eyebrow, titulo_pagina, subtitulo_pagina,
                razao_social, cnpj, endereco, diretoria_resumo, texto_compromisso
            ) VALUES (
                1, :eyebrow, :titulo_pagina, :subtitulo_pagina,
                :razao_social, :cnpj, :endereco, :diretoria_resumo, :texto_compromisso
            )
            ON DUPLICATE KEY UPDATE
                eyebrow = VALUES(eyebrow),
                titulo_pagina = VALUES(titulo_pagina),
                subtitulo_pagina = VALUES(subtitulo_pagina),
                razao_social = VALUES(razao_social),
                cnpj = VALUES(cnpj),
                endereco = VALUES(endereco),
                diretoria_resumo = VALUES(diretoria_resumo),
                texto_compromisso = VALUES(texto_compromisso)
        ");

        $stmt->execute([
            ':eyebrow'           => trim($_POST['eyebrow'] ?? 'Prestação de Contas & Governança'),
            ':titulo_pagina'     => trim($_POST['titulo_pagina'] ?? 'Portal da Transparência APBEM'),
            ':subtitulo_pagina'  => trim($_POST['subtitulo_pagina'] ?? ''),
            ':razao_social'      => trim($_POST['razao_social'] ?? ''),
            ':cnpj'              => trim($_POST['cnpj'] ?? ''),
            ':endereco'          => trim($_POST['endereco'] ?? ''),
            ':diretoria_resumo'  => trim($_POST['diretoria_resumo'] ?? ''),
            ':texto_compromisso' => trim($_POST['texto_compromisso'] ?? ''),
        ]);

        ob_clean();
        echo json_encode(['sucesso' => true, 'mensagem' => 'Dados institucionais da Transparência atualizados!']);
        exit;
    }

    // =========================================================
    // 2. ALTERNAR VISIBILIDADE DO DOCUMENTO
    // =========================================================
    if ($acao === 'alternar_status') {
        $id = (int)($_POST['id'] ?? 0);
        $novoStatus = ($_POST['status'] ?? '') === 'publicado' ? 'publicado' : 'rascunho';

        if ($id <= 0) {
            throw new RuntimeException('ID do documento inválido.');
        }

        $stmt = $pdo->prepare("UPDATE transparencia_documentos SET status = :status WHERE id = :id");
        $stmt->execute([':status' => $novoStatus, ':id' => $id]);

        ob_clean();
        echo json_encode(['sucesso' => true, 'mensagem' => 'Visibilidade atualizada!']);
        exit;
    }

    // =========================================================
    // 3. EXCLUIR DOCUMENTO
    // =========================================================
    if ($acao === 'excluir_documento') {
        $id = (int)($_POST['id'] ?? 0);
        if ($id <= 0) {
            throw new RuntimeException('ID do documento inválido.');
        }

        $stmtBusca = $pdo->prepare("SELECT arquivo FROM transparencia_documentos WHERE id = :id LIMIT 1");
        $stmtBusca->execute([':id' => $id]);
        $arq = $stmtBusca->fetchColumn();

        $stmt = $pdo->prepare("DELETE FROM transparencia_documentos WHERE id = :id");
        $stmt->execute([':id' => $id]);

        if ($arq && str_starts_with($arq, 'uploads/')) {
            $caminhoFisico = dirname(__DIR__, 2) . '/' . $arq;
            if (is_file($caminhoFisico)) {
                @unlink($caminhoFisico);
            }
        }

        ob_clean();
        echo json_encode(['sucesso' => true, 'mensagem' => 'Documento excluído com sucesso!']);
        exit;
    }

    // =========================================================
    // 4. CADASTRAR OU EDITAR DOCUMENTO (PDF / IMAGEM)
    // =========================================================
    $idEdit        = (int)($_POST['id'] ?? 0);
    $titulo        = trim($_POST['titulo'] ?? '');
    $categoria     = trim($_POST['categoria'] ?? 'Prestação de Contas');
    $anoReferencia = (int)($_POST['ano_referencia'] ?? date('Y'));
    $dataPub       = trim($_POST['data_publicacao'] ?? date('Y-m-d'));
    $descricao     = trim($_POST['descricao'] ?? '');
    $status        = in_array($_POST['status'] ?? '', ['publicado', 'rascunho'], true) ? $_POST['status'] : 'publicado';
    $arquivoAtual  = trim($_POST['arquivo_atual'] ?? '');
    $tamanhoKb     = (int)($_POST['tamanho_kb_atual'] ?? 0);

    if ($titulo === '') {
        throw new RuntimeException('Informe o título do documento.');
    }

    $pastaUploads = dirname(__DIR__, 2) . '/uploads';
    if (!is_dir($pastaUploads) && !@mkdir($pastaUploads, 0775, true)) {
        throw new RuntimeException('Não foi possível criar a pasta /uploads.');
    }

    if (isset($_FILES['documento_upload']) && $_FILES['documento_upload']['error'] !== UPLOAD_ERR_NO_FILE) {
        $file = $_FILES['documento_upload'];
        if ($file['error'] !== UPLOAD_ERR_OK) {
            throw new RuntimeException('Erro no upload do arquivo (código PHP: ' . $file['error'] . ').');
        }
        if ($file['size'] > 15 * 1024 * 1024) {
            throw new RuntimeException('O documento deve ter no máximo 15 MB.');
        }

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime  = $finfo->file($file['tmp_name']);
        $extensoes = [
            'application/pdf' => 'pdf',
            'image/jpeg'      => 'jpg',
            'image/png'       => 'png',
            'image/webp'      => 'webp'
        ];

        if (!isset($extensoes[$mime])) {
            throw new RuntimeException('Formato não permitido. Envie PDF, JPG, PNG ou WEBP.');
        }

        $nomeArquivo = 'transp-' . $anoReferencia . '-' . date('Ymd-His') . '-' . bin2hex(random_bytes(3)) . '.' . $extensoes[$mime];
        if (!@move_uploaded_file($file['tmp_name'], $pastaUploads . '/' . $nomeArquivo)) {
            throw new RuntimeException('Permissão negada ao gravar arquivo em /uploads.');
        }

        $arquivoAtual = 'uploads/' . $nomeArquivo;
        $tamanhoKb    = max(1, (int)round($file['size'] / 1024));
    }

    if ($arquivoAtual === '') {
        throw new RuntimeException('Selecione um arquivo PDF ou imagem para publicar o documento.');
    }

    if ($idEdit > 0) {
        $stmt = $pdo->prepare("
            UPDATE transparencia_documentos SET
                titulo = :titulo,
                categoria = :categoria,
                ano_referencia = :ano_referencia,
                data_publicacao = :data_publicacao,
                descricao = :descricao,
                arquivo = :arquivo,
                tamanho_kb = :tamanho_kb,
                status = :status
            WHERE id = :id
        ");
        $stmt->execute([
            ':titulo'          => $titulo,
            ':categoria'       => $categoria,
            ':ano_referencia'  => $anoReferencia,
            ':data_publicacao' => $dataPub,
            ':descricao'       => $descricao,
            ':arquivo'         => $arquivoAtual,
            ':tamanho_kb'      => $tamanhoKb,
            ':status'          => $status,
            ':id'              => $idEdit
        ]);
        $msg = 'Documento atualizado com sucesso!';
    } else {
        $stmt = $pdo->prepare("
            INSERT INTO transparencia_documentos (
                titulo, categoria, ano_referencia, data_publicacao,
                descricao, arquivo, tamanho_kb, status
            ) VALUES (
                :titulo, :categoria, :ano_referencia, :data_publicacao,
                :descricao, :arquivo, :tamanho_kb, :status
            )
        ");
        $stmt->execute([
            ':titulo'          => $titulo,
            ':categoria'       => $categoria,
            ':ano_referencia'  => $anoReferencia,
            ':data_publicacao' => $dataPub,
            ':descricao'       => $descricao,
            ':arquivo'         => $arquivoAtual,
            ':tamanho_kb'      => $tamanhoKb,
            ':status'          => $status
        ]);
        $msg = 'Documento publicado no Portal da Transparência!';
    }

    ob_clean();
    echo json_encode(['sucesso' => true, 'mensagem' => $msg]);
} catch (Throwable $e) {
    ob_clean();
    http_response_code(500);
    echo json_encode(['sucesso' => false, 'mensagem' => 'Erro: ' . $e->getMessage()]);
}