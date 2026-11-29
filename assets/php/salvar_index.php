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
        echo json_encode(['sucesso' => false, 'mensagem' => 'As imagens enviadas ultrapassam o limite permitido pelo servidor (post_max_size).']);
        exit;
    }

    $pastaUploads = dirname(__DIR__, 2) . '/uploads';
    if (!is_dir($pastaUploads) && !@mkdir($pastaUploads, 0775, true)) {
        throw new RuntimeException('Não foi possível criar a pasta /uploads.');
    }

    function processarUploadIndex(array $fileInfo, string $caminhoAtual, string $prefixo, string $pastaUploads): string {
        $erro = $fileInfo['error'] ?? UPLOAD_ERR_NO_FILE;
        if ($erro === UPLOAD_ERR_NO_FILE || empty($fileInfo['tmp_name'])) {
            return $caminhoAtual;
        }
        if ($erro !== UPLOAD_ERR_OK) {
            throw new RuntimeException('Erro no upload da imagem (código PHP: ' . $erro . ').');
        }
        if ($fileInfo['size'] > 5 * 1024 * 1024) {
            throw new RuntimeException('Cada imagem deve ter no máximo 5 MB.');
        }

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime  = $finfo->file($fileInfo['tmp_name']);
        $extensoes = [
            'image/jpeg' => 'jpg',
            'image/png'  => 'png',
            'image/webp' => 'webp'
        ];

        if (!isset($extensoes[$mime])) {
            throw new RuntimeException('Formato de imagem inválido. Use JPG, PNG ou WEBP.');
        }

        $nomeArquivo = $prefixo . '-' . date('Ymd-His') . '-' . bin2hex(random_bytes(3)) . '.' . $extensoes[$mime];
        if (!@move_uploaded_file($fileInfo['tmp_name'], $pastaUploads . '/' . $nomeArquivo)) {
            throw new RuntimeException('Permissão negada ao salvar imagem em /uploads.');
        }

        return 'uploads/' . $nomeArquivo;
    }

    $toposPost   = $_POST['topos'] ?? [];
    $heroFiles   = $_FILES['topo_hero_upload'] ?? [];
    $eventoFiles = $_FILES['topo_evento_upload'] ?? [];

    if (!is_array($toposPost) || count($toposPost) === 0) {
        throw new RuntimeException('É necessário manter pelo menos 1 Topo na página inicial.');
    }

    $pdo->beginTransaction();

    // 1. Atualiza Topos (Carrossel)
    $pdo->exec("DELETE FROM site_topos");

    $stmtTopo = $pdo->prepare("
        INSERT INTO site_topos (
            ordem, hero_eyebrow, hero_titulo, hero_texto,
            hero_btn_laranja, hero_btn_laranja_url, hero_btn_azul, hero_btn_azul_url,
            social_numero, social_texto, hero_foto, hero_foto_alt,
            evento_foto, evento_foto_alt, evento_titulo, evento_subtitulo, evento_url
        ) VALUES (
            :ordem, :hero_eyebrow, :hero_titulo, :hero_texto,
            :hero_btn_laranja, :hero_btn_laranja_url, :hero_btn_azul, :hero_btn_azul_url,
            :social_numero, :social_texto, :hero_foto, :hero_foto_alt,
            :evento_foto, :evento_foto_alt, :evento_titulo, :evento_subtitulo, :evento_url
        )
    ");

    $ordemTopo = 0;
    foreach ($toposPost as $idx => $topo) {
        $titulo = trim($topo['hero_titulo'] ?? '');
        if ($titulo === '') {
            continue;
        }

        $heroFoto = trim($topo['hero_foto_atual'] ?? 'assets/img/foto_hero.png');
        if (isset($heroFiles['error'][$idx]) && $heroFiles['error'][$idx] !== UPLOAD_ERR_NO_FILE) {
            $fileHero = [
                'name'     => $heroFiles['name'][$idx] ?? '',
                'type'     => $heroFiles['type'][$idx] ?? '',
                'tmp_name' => $heroFiles['tmp_name'][$idx] ?? '',
                'error'    => $heroFiles['error'][$idx],
                'size'     => $heroFiles['size'][$idx] ?? 0,
            ];
            $heroFoto = processarUploadIndex($fileHero, $heroFoto, 'topo-hero', $pastaUploads);
        }

        $eventoFoto = trim($topo['evento_foto_atual'] ?? 'assets/img/caravana-em.png');
        if (isset($eventoFiles['error'][$idx]) && $eventoFiles['error'][$idx] !== UPLOAD_ERR_NO_FILE) {
            $fileEvento = [
                'name'     => $eventoFiles['name'][$idx] ?? '',
                'type'     => $eventoFiles['type'][$idx] ?? '',
                'tmp_name' => $eventoFiles['tmp_name'][$idx] ?? '',
                'error'    => $eventoFiles['error'][$idx],
                'size'     => $eventoFiles['size'][$idx] ?? 0,
            ];
            $eventoFoto = processarUploadIndex($fileEvento, $eventoFoto, 'topo-evento', $pastaUploads);
        }

        $stmtTopo->execute([
            ':ordem'                => $ordemTopo++,
            ':hero_eyebrow'         => trim($topo['hero_eyebrow'] ?? 'Associação Paraibana de Esclerose Múltipla'),
            ':hero_titulo'          => $titulo,
            ':hero_texto'           => trim($topo['hero_texto'] ?? ''),
            ':hero_btn_laranja'     => trim($topo['hero_btn_laranja'] ?? ''),
            ':hero_btn_laranja_url' => trim($topo['hero_btn_laranja_url'] ?? '#doar'),
            ':hero_btn_azul'        => trim($topo['hero_btn_azul'] ?? ''),
            ':hero_btn_azul_url'    => trim($topo['hero_btn_azul_url'] ?? '#sessoes'),
            ':social_numero'        => trim($topo['social_numero'] ?? ''),
            ':social_texto'         => trim($topo['social_texto'] ?? ''),
            ':hero_foto'            => $heroFoto,
            ':hero_foto_alt'        => trim($topo['hero_foto_alt'] ?? ''),
            ':evento_foto'          => $eventoFoto,
            ':evento_foto_alt'      => trim($topo['evento_foto_alt'] ?? ''),
            ':evento_titulo'        => trim($topo['evento_titulo'] ?? ''),
            ':evento_subtitulo'     => trim($topo['evento_subtitulo'] ?? ''),
            ':evento_url'           => trim($topo['evento_url'] ?? ''),
        ]);
    }

    // 2. Atualiza Sessões Dinâmicas
    $pdo->exec("DELETE FROM site_sessoes");

    $sessoesPost  = $_POST['sessoes'] ?? [];
    $sessoesFiles = $_FILES['sessao_foto_upload'] ?? [];

    if (is_array($sessoesPost)) {
        $stmtSessao = $pdo->prepare("
            INSERT INTO site_sessoes (
                ordem, eyebrow, titulo, texto, foto, foto_alt, posicao_imagem,
                btn_laranja, btn_laranja_url, btn_azul, btn_azul_url
            ) VALUES (
                :ordem, :eyebrow, :titulo, :texto, :foto, :foto_alt, :posicao_imagem,
                :btn_laranja, :btn_laranja_url, :btn_azul, :btn_azul_url
            )
        ");

        $ordemSessao = 0;
        foreach ($sessoesPost as $idx => $sessao) {
            $titulo = trim($sessao['titulo'] ?? '');
            $texto  = trim($sessao['texto'] ?? '');
            if ($titulo === '' && $texto === '') {
                continue;
            }

            $fotoAtual = trim($sessao['foto_atual'] ?? 'assets/img/sobre-apbem.jpg');
            if (isset($sessoesFiles['error'][$idx]) && $sessoesFiles['error'][$idx] !== UPLOAD_ERR_NO_FILE) {
                $fileSessao = [
                    'name'     => $sessoesFiles['name'][$idx] ?? '',
                    'type'     => $sessoesFiles['type'][$idx] ?? '',
                    'tmp_name' => $sessoesFiles['tmp_name'][$idx] ?? '',
                    'error'    => $sessoesFiles['error'][$idx],
                    'size'     => $sessoesFiles['size'][$idx] ?? 0,
                ];
                $fotoAtual = processarUploadIndex($fileSessao, $fotoAtual, 'sessao', $pastaUploads);
            }

            $posicao = ($sessao['posicao_imagem'] ?? 'esquerda') === 'direita' ? 'direita' : 'esquerda';

            $stmtSessao->execute([
                ':ordem'           => $ordemSessao++,
                ':eyebrow'         => trim($sessao['eyebrow'] ?? ''),
                ':titulo'          => $titulo,
                ':texto'           => $texto,
                ':foto'            => $fotoAtual,
                ':foto_alt'        => trim($sessao['foto_alt'] ?? $titulo),
                ':posicao_imagem'  => $posicao,
                ':btn_laranja'     => trim($sessao['btn_laranja'] ?? ''),
                ':btn_laranja_url' => trim($sessao['btn_laranja_url'] ?? ''),
                ':btn_azul'        => trim($sessao['btn_azul'] ?? ''),
                ':btn_azul_url'    => trim($sessao['btn_azul_url'] ?? ''),
            ]);
        }
    }

    $pdo->commit();

    ob_clean();
    echo json_encode([
        'sucesso'  => true,
        'mensagem' => 'Topos e Sessões salvos no MySQL e publicados na Página Inicial!'
    ]);
} catch (Throwable $e) {
    if (isset($pdo) && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    ob_clean();
    http_response_code(500);
    echo json_encode(['sucesso' => false, 'mensagem' => 'Erro: ' . $e->getMessage()]);
}