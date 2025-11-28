<?php
session_start();

function require_role($allowed_roles) {
    if (!isset($_SESSION['user_id'])) {
        http_response_code(401);
        echo json_encode(['success' => false, 'msg' => 'Non autorisé']);
        exit;
    }

    if (!in_array($_SESSION['role'], $allowed_roles)) {
        http_response_code(403);
        echo json_encode(['success' => false, 'msg' => 'Accès refusé']);
        exit;
    }
}
