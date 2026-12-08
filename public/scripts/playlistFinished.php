<?php
    header("Access-Control-Allow-Origin: *");
    header("Access-Control-Allow-Headers: *");
    
    $email = 'parent@example.com';
    
    $ds = DIRECTORY_SEPARATOR;
    $baseDirectory = '../video';
    
    $playlist = isset($_GET['playlist']) && is_string($_GET['playlist']) ? $_GET['playlist'] : '';

    // Accept only the exact name of an existing playlist folder inside $baseDirectory.
    // This blocks paths like "../something" and line breaks that could add email headers.
    $playlists = array_diff(scandir($baseDirectory) ?: array(), array('.', '..'));
    $isKnownPlaylist = in_array($playlist, $playlists, true)
        && is_dir($baseDirectory . $ds . $playlist)
        && ! preg_match('/[\x00-\x1F\x7F]/', $playlist);

    if ($isKnownPlaylist) {
        $topic = 'Playlist ' . $playlist . ' was finished';
        $body = $topic . "\n" . 'Please upload new episodes';
        mail($email, $topic, $body);
    }
    echo json_encode(array('data' => 'ok',));
?>

