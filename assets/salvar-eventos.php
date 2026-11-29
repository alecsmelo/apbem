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
        echo json_encode(['sucesso' => false, 'mensagem' => 'Os arquivos enviados ultrapassam o limite do servidor (post_max_size).']);
        exit;
    }

    $acao = trim($_POST['acao'] ?? 'salvar_evento');

    // =========================================================
    // 1. SALVAR CONFIGURAÇÕES DA PÁGINA PÚBLICA DE EVENTOS
    // =========================================================
    if ($acao === 'salvar_config') {
        $stmt = $pdo->prepare("
            INSERT INTO site_eventos_config (
                id, eyebrow, titulo_pagina, subtitulo_pagina,
                mostrar_proximos, mostrar_realizados, mostrar_galeria_geral
            ) VALUES (
                1, :eyebrow, :titulo_pagina, :subtitulo_pagina,
                :mostrar_proximos, :mostrar_realizados, :mostrar_galeria_geral
            )
            ON DUPLICATE KEY UPDATE
                eyebrow = VALUES(eyebrow),
                titulo_pagina = VALUES(titulo_pagina),
                subtitulo_pagina = VALUES(subtitulo_pagina),
                mostrar_proximos = VALUES(mostrar_proximos),
                mostrar_realizados = VALUES(mostrar_realizados),
                mostrar_galeria_geral = VALUES(mostrar_galeria_geral)
        ");

        $stmt->execute([
            ':eyebrow'               => trim($_POST['eyebrow'] ?? 'Agenda & Ações Sociais'),
            ':titulo_pagina'         => trim($_POST['titulo_pagina'] ?? 'Eventos e Campanhas APBEM'),
            ':subtitulo_pagina'      => trim($_POST['subtitulo_pagina'] ?? ''),
            ':mostrar_proximos'      => !empty($_POST['mostrar_proximos']) ? 1 : 0,
            ':mostrar_realizados'    => !empty($_POST['mostrar_realizados']) ? 1 : 0,
            ':mostrar_galeria_geral' => !empty($_POST['mostrar_galeria_geral']) ? 1 : 0,
        ]);

        ob_clean();
        echo json_encode(['sucesso' => true, 'mensagem' => 'Configurações da página de eventos atualizadas!']);
        exit;
    }

    // =========================================================
    // 2. ALTERNAR STATUS RÁPIDO (PUBLICADO / RASCUNHO)
    // =========================================================
    if ($acao === 'alternar_status') {
        $id = (int)($_POST['id'] ?? 0);
        $novoStatus = ($_POST['status'] ?? '') === 'publicado' ? 'publicado' : 'rascunho';

        if ($id <= 0) {
            throw new RuntimeException('ID do evento inválido.');
        }

        $stmt = $pdo->prepare("UPDATE eventos SET status = :status WHERE id = :id");
        $stmt->execute([':status' => $novoStatus, ':id' => $id]);

        ob_clean();
        echo json_encode(['sucesso' => true, 'mensagem' => 'Status do evento alterado para ' . $novoStatus . '.']);
        exit;
    }

    // =========================================================
    // 3. EXCLUIR FOTO INDIVIDUAL DA GALERIA
    // =========================================================
    if ($acao === 'excluir_foto') {
        $fotoId = (int)($_POST['foto_id'] ?? 0);
        if ($fotoId <= 0) {
            throw new RuntimeException('ID da foto inválido.');
        }

        $stmt = $pdo->prepare("DELETE FROM evento_fotos WHERE id = :id");
        $stmt->execute([':id' => $fotoId]);

        ob_clean();
        echo json_encode(['sucesso' => true, 'mensagem' => 'Foto removida da galeria.']);
        exit;
    }

    // =========================================================
    // 4. EXCLUIR EVENTO COMPLETO
    // =========================================================
    if ($acao === 'excluir_evento') {
        $id = (int)($_POST['id'] ?? 0);
        if ($id <= 0) {
            throw new RuntimeException('ID do evento inválido.');
        }

        $stmt = $pdo->prepare("DELETE FROM eventos WHERE id = :id");
        $stmt->execute([':id' => $id]);

        ob_clean();
        echo json_encode(['sucesso' => true, 'mensagem' => 'Evento excluído com sucesso!']);
        exit;
    }

    // =========================================================
    // 5. CRIAR OU ATUALIZAR EVENTO + GALERIA DE FOTOS
    // =========================================================
    $idEdit        = (int)($_POST['id'] ?? 0);
    $titulo        = trim($_POST['titulo'] ?? '');
    $realizacao    = trim($_POST['realizacao'] ?? 'APBEM');
    $dataEvento    = trim($_POST['data_evento'] ?? date('Y-m-d'));
    $horario       = trim($_POST['horario'] ?? '');
    $localEvento   = trim($_POST['local_evento'] ?? '');
    $descricao     = trim($_POST['descricao'] ?? '');
    $bannerAtual   = trim($_POST['banner_atual'] ?? 'assets/img/caravana-em.png');
    $bannerAlt     = trim($_POST['banner_alt'] ?? $titulo);
    $status        = in_array($_POST['status'] ?? '', ['publicado', 'rascunho'], true) ? $_POST['status'] : 'publicado';
    $destaqueCapa  = !empty($_POST['destaque_capa']) ? 1 : 0;
    $exibirGaleria = !empty($_POST['exibir_galeria']) ? 1 : 0;

    if ($titulo === '') {
        throw new RuntimeException('Informe o título do evento.');
    }

    $pastaUploads = dirname(__DIR__, 2) . '/uploads';
    if (!is_dir($pastaUploads) && !@mkdir($pastaUploads, 0775, true)) {
        throw new RuntimeException('Não foi possível criar a pasta /uploads.');
    }

    function validarESalvarImagemEvento(array $file, string $prefixo, string $pastaUploads): string {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            throw new RuntimeException('Erro no upload de imagem (código PHP: ' . $file['error'] . ').');
        }
        if ($file['size'] > 6 * 1024 * 1024) {
            throw new RuntimeException('Cada imagem deve ter no máximo 6 MB.');
        }

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime  = $finfo->file($file['tmp_name']);
        $extensoes = [
            'image/jpeg' => 'jpg',
            'image/png'  => 'png',
            'image/webp' => 'webp'
        ];

        if (!isset($extensoes[$mime])) {
            throw new RuntimeException('Formato inválido. Use JPG, PNG ou WEBP.');
        }

        $nomeArquivo = $prefixo . '-' . date('Ymd-His') . '-' . bin2hex(random_bytes(3)) . '.' . $extensoes[$mime];
        if (!@move_uploaded_file($file['tmp_name'], $pastaUploads . '/' . $nomeArquivo)) {
            throw new RuntimeException('Permissão negada ao gravar em /uploads.');
        }

        return 'uploads/' . $nomeArquivo;
    }

    if (isset($_FILES['banner_upload']) && $_FILES['banner_upload']['error'] !== UPLOAD_ERR_NO_FILE) {
        $bannerAtual = validarESalvarImagemEvento($_FILES['banner_upload'], 'evento-banner', $pastaUploads);
    }

    $pdo->beginTransaction();

    if ($destaqueCapa === 1) {
        $pdo->exec("UPDATE eventos SET destaque_capa = 0");
    }

    if ($idEdit > 0) {
        $stmt = $pdo->prepare("
            UPDATE eventos SET
                titulo = :titulo, realizacao = :realizacao, data_evento = :data_evento,
                horario = :horario, local_evento = :local_evento, descricao = :descricao,
                banner = :banner, banner_alt = :banner_alt, status = :status,
                destaque_capa = :destaque_capa, exibir_galeria = :exibir_galeria
            WHERE id = :id
        ");
        $stmt->execute([
            ':titulo'         => $titulo,
            ':realizacao'     => $realizacao,
            ':data_evento'    => $dataEvento,
            ':horario'        => $horario,
            ':local_evento'   => $localEvento,
            ':descricao'      => $descricao,
            ':banner'         => $bannerAtual,
            ':banner_alt'     => $bannerAlt !== '' ? $bannerAlt : $titulo,
            ':status'         => $status,
            ':destaque_capa'  => $destaqueCapa,
            ':exibir_galeria' => $exibirGaleria,
            ':id'             => $idEdit
        ]);
        $eventoId = $idEdit;
        $msg = 'Evento atualizado com sucesso!';
    } else {
        $stmt = $pdo->prepare("
            INSERT INTO eventos (
                titulo, realizacao, data_evento, horario, local_evento, descricao,
                banner, banner_alt, status, destaque_capa, exibir_galeria
            ) VALUES (
                :titulo, :realizacao, :data_evento, :horario, :local_evento, :descricao,
                :banner, :banner_alt, :status, :destaque_capa, :exibir_galeria
            )
        ");
        $stmt->execute([
            ':titulo'         => $titulo,
            ':realizacao'     => $realizacao,
            ':data_evento'    => $dataEvento,
            ':horario'        => $horario,
            ':local_evento'   => $localEvento,
            ':descricao'      => $descricao,
            ':banner'         => $bannerAtual,
            ':banner_alt'     => $bannerAlt !== '' ? $bannerAlt : $titulo,
            ':status'         => $status,
            ':destaque_capa'  => $destaqueCapa,
            ':exibir_galeria' => $exibirGaleria
        ]);
        $eventoId = (int)$pdo->lastInsertId();
        $msg = 'Evento criado com sucesso!';
    }

    // Atualiza legendas das fotos já existentes na galeria
    if (!empty($_POST['legenda_existente']) && is_array($_POST['legenda_existente'])) {
        $stmtLeg = $pdo->prepare("UPDATE evento_fotos SET legenda = :legenda WHERE id = :id AND evento_id = :evento_id");
        foreach ($_POST['legenda_existente'] as $fotoId => $legendaTexto) {
            $stmtLeg->execute([
                ':legenda'   => trim($legendaTexto),
                ':id'        => (int)$fotoId,
                ':evento_id' => $eventoId
            ]);
        }
    }

    // Processa upload múltiplo de novas fotos para a galeria do evento
    if (!empty($_FILES['galeria_upload']['name'][0])) {
        $arquivos = $_FILES['galeria_upload'];
        $totalNovas = count($arquivos['name']);
        $legendaPadraoGaleria = trim($_POST['nova_legenda_padrao'] ?? $titulo);

        $stmtOrdem = $pdo->prepare("SELECT COALESCE(MAX(ordem), 0) FROM evento_fotos WHERE evento_id = :eid");
        $stmtOrdem->execute([':eid' => $eventoId]);
        $ordemAtual = (int)$stmtOrdem->fetchColumn();

        $stmtInsertFoto = $pdo->prepare("
            INSERT INTO evento_fotos (evento_id, arquivo, legenda, ordem)
            VALUES (:evento_id, :arquivo, :legenda, :ordem)
        ");

        for ($i = 0; $i < $totalNovas; $i++) {
            if (($arquivos['error'][$i] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
                continue;
            }
            $fileUnit = [
                'name'     => $arquivos['name'][$i],
                'type'     => $arquivos['type'][$i],
                'tmp_name' => $arquivos['tmp_name'][$i],
                'error'    => $arquivos['error'][$i],
                'size'     => $arquivos['size'][$i],
            ];
            $caminhoFoto = validarESalvarImagemEvento($fileUnit, 'evento-gal', $pastaUploads);
            $stmtInsertFoto->execute([
                ':evento_id' => $eventoId,
                ':arquivo'   => $caminhoFoto,
                ':legenda'   => $legendaPadraoGaleria,
                ':ordem'     => ++$ordemAtual
            ]);
        }
    }

    // Se marcado como destaque na capa, sincroniza o Card Azul do primeiro Topo
    if ($destaqueCapa === 1 && $status === 'publicado') {
        $stmtSyncTopo = $pdo->prepare("
            UPDATE site_topos SET
                evento_titulo = :titulo,
                evento_subtitulo = :subtitulo,
                evento_foto = :foto,
                evento_foto_alt = :foto_alt,
                evento_url = :url
            ORDER BY ordem ASC, id ASC
            LIMIT 1
        ");
        $stmtSyncTopo->execute([
            ':titulo'    => $titulo,
            ':subtitulo' => $realizacao . ' • ' . date('d/m/Y', strtotime($dataEvento)),
            ':foto'      => $bannerAtual,
            ':foto_alt'  => $bannerAlt !== '' ? $bannerAlt : $titulo,
            ':url'       => 'eventos.php#evento-' . $eventoId
        ]);
    }

    $pdo->commit();

    ob_clean();
    echo json_encode(['sucesso' => true, 'mensagem' => $msg, 'evento_id' => $eventoId]);
} catch (Throwable $e) {
    if (isset($pdo) && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    ob_clean();
    http_response_code(500);
    echo json_encode(['sucesso' => false, 'mensagem' => 'Erro: ' . $e->getMessage()]);
}