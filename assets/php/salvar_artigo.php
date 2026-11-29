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
        echo json_encode(['sucesso' => false, 'mensagem' => 'A imagem enviada ultrapassa o limite do servidor.']);
        exit;
    }

    $acao = trim($_POST['acao'] ?? 'salvar');

    if ($acao === 'excluir') {
        $idExcluir = (int)($_POST['id'] ?? 0);
        if ($idExcluir <= 0) {
            throw new RuntimeException('ID do artigo inválido.');
        }

        $stmt = $pdo->prepare("DELETE FROM artigos WHERE id = :id");
        $stmt->execute([':id' => $idExcluir]);

        ob_clean();
        echo json_encode(['sucesso' => true, 'mensagem' => 'Artigo excluído com sucesso!']);
        exit;
    }

    $idEdit    = (int)($_POST['id'] ?? 0);
    $titulo    = trim($_POST['titulo'] ?? '');
    $resumo    = trim($_POST['resumo'] ?? '');
    $categoria = trim($_POST['categoria'] ?? 'Informativo');
    $autor     = trim($_POST['autor'] ?? 'Equipe APBEM');
    $dataPub   = trim($_POST['data_publicacao'] ?? date('Y-m-d'));
    $status    = in_array($_POST['status'] ?? '', ['publicado', 'rascunho'], true) ? $_POST['status'] : 'publicado';
    $conteudo  = trim($_POST['conteudo'] ?? '');
    $capaAtual = trim($_POST['capa_atual'] ?? 'assets/img/sobre-apbem.jpg');
    $capaAlt   = trim($_POST['capa_alt'] ?? $titulo);

    if ($titulo === '' || $conteudo === '') {
        throw new RuntimeException('Preencha pelo menos o Título e o Conteúdo do artigo.');
    }

    $pastaUploads = dirname(__DIR__, 2) . '/uploads';
    if (!is_dir($pastaUploads) && !@mkdir($pastaUploads, 0775, true)) {
        throw new RuntimeException('Não foi possível criar a pasta /uploads.');
    }

    if (isset($_FILES['capa_upload']) && $_FILES['capa_upload']['error'] !== UPLOAD_ERR_NO_FILE) {
        $file = $_FILES['capa_upload'];
        if ($file['error'] !== UPLOAD_ERR_OK) {
            throw new RuntimeException('Erro no upload da imagem (código PHP: ' . $file['error'] . ').');
        }
        if ($file['size'] > 5 * 1024 * 1024) {
            throw new RuntimeException('A imagem deve ter no máximo 5 MB.');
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

        $nomeArquivo = 'artigo-' . date('Ymd-His') . '-' . bin2hex(random_bytes(3)) . '.' . $extensoes[$mime];
        if (!@move_uploaded_file($file['tmp_name'], $pastaUploads . '/' . $nomeArquivo)) {
            throw new RuntimeException('Permissão negada ao salvar imagem em /uploads.');
        }

        $capaAtual = 'uploads/' . $nomeArquivo;
    }

    $slugBase = @iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $titulo);
    $slugBase = strtolower(trim(preg_replace('/[^a-zA-Z0-9]+/', '-', (string)$slugBase), '-'));
    if ($slugBase === '') {
        $slugBase = 'artigo-' . time();
    }

    $tagsPermitidas = '<p><br><b><strong><i><em><u><h2><h3><h4><ul><ol><li><blockquote><a>';
    $conteudoLimpo  = strip_tags($conteudo, $tagsPermitidas);

    if ($idEdit > 0) {
        $stmt = $pdo->prepare("
            UPDATE artigos SET
                slug = :slug, titulo = :titulo, resumo = :resumo, categoria = :categoria,
                autor = :autor, data_publicacao = :data_publicacao, status = :status,
                capa = :capa, capa_alt = :capa_alt, conteudo = :conteudo, atualizado_por = :atualizado_por
            WHERE id = :id
        ");
        $stmt->execute([
            ':slug'            => $slugBase,
            ':titulo'          => $titulo,
            ':resumo'          => $resumo,
            ':categoria'       => $categoria,
            ':autor'           => $autor,
            ':data_publicacao' => $dataPub,
            ':status'          => $status,
            ':capa'            => $capaAtual,
            ':capa_alt'        => $capaAlt !== '' ? $capaAlt : $titulo,
            ':conteudo'        => $conteudoLimpo,
            ':atualizado_por'  => $_SESSION['admin_user'] ?? 'admin',
            ':id'              => $idEdit
        ]);
        $msg = 'Artigo atualizado com sucesso!';
    } else {
        $stmt = $pdo->prepare("
            INSERT INTO artigos (
                slug, titulo, resumo, categoria, autor, data_publicacao,
                status, capa, capa_alt, conteudo, atualizado_por
            ) VALUES (
                :slug, :titulo, :resumo, :categoria, :autor, :data_publicacao,
                :status, :capa, :capa_alt, :conteudo, :atualizado_por
            )
        ");
        $stmt->execute([
            ':slug'            => $slugBase,
            ':titulo'          => $titulo,
            ':resumo'          => $resumo,
            ':categoria'       => $categoria,
            ':autor'           => $autor,
            ':data_publicacao' => $dataPub,
            ':status'          => $status,
            ':capa'            => $capaAtual,
            ':capa_alt'        => $capaAlt !== '' ? $capaAlt : $titulo,
            ':conteudo'        => $conteudoLimpo,
            ':atualizado_por'  => $_SESSION['admin_user'] ?? 'admin'
        ]);
        $msg = 'Artigo criado com sucesso!';
    }

    ob_clean();
    echo json_encode(['sucesso' => true, 'mensagem' => $msg]);
} catch (Throwable $e) {
    ob_clean();
    http_response_code(500);
    echo json_encode(['sucesso' => false, 'mensagem' => 'Erro: ' . $e->getMessage()]);
}