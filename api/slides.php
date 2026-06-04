<?php
require_once 'config.php';

$conn = getConnection();
$method = $_SERVER['REQUEST_METHOD'];
$input = json_decode(file_get_contents('php://input'), true) ?? [];
$action = $_GET['action'] ?? '';

switch ($method) {
    case 'GET':
        if ($action === 'all')          getAllData($conn);
        elseif (isset($_GET['id']))     getCategory($conn, (int)$_GET['id']);
        else                            getCategories($conn);
        break;
    case 'POST':
        if ($action === 'category')     createCategory($conn, $input);
        elseif ($action === 'slide')    createSlide($conn, $input);
        break;
    case 'PUT':
        if ($action === 'category')     updateCategory($conn, $input);
        elseif ($action === 'slide')    updateSlide($conn, $input);
        break;
    case 'DELETE':
        if ($action === 'category')     deleteCategory($conn, (int)$_GET['id']);
        elseif ($action === 'slide')    deleteSlide($conn, (int)$_GET['id']);
        break;
    default:
        echo json_encode(['success' => false, 'message' => 'Method not allowed']);
}

$conn->close();

/* ───── READ ───── */

function getAllData($conn) {
    $categories = [];
    $res = $conn->query("SELECT * FROM categories ORDER BY sort_order ASC, id ASC");
    while ($cat = $res->fetch_assoc()) {
        $cat['slides'] = [];
        $stmt = $conn->prepare("SELECT * FROM slides WHERE category_id = ? ORDER BY sort_order ASC, id ASC");
        $stmt->bind_param('i', $cat['id']);
        $stmt->execute();
        $sr = $stmt->get_result();
        while ($s = $sr->fetch_assoc()) $cat['slides'][] = $s;
        $stmt->close();
        $categories[] = $cat;
    }
    echo json_encode(['success' => true, 'data' => $categories]);
}

function getCategories($conn) {
    $res = $conn->query("SELECT * FROM categories ORDER BY sort_order ASC");
    $rows = [];
    while ($r = $res->fetch_assoc()) $rows[] = $r;
    echo json_encode(['success' => true, 'data' => $rows]);
}

function getCategory($conn, $id) {
    $stmt = $conn->prepare("SELECT * FROM categories WHERE id = ?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $cat = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    if (!$cat) { echo json_encode(['success' => false, 'message' => 'Not found']); return; }
    $stmt2 = $conn->prepare("SELECT * FROM slides WHERE category_id = ? ORDER BY sort_order ASC");
    $stmt2->bind_param('i', $id);
    $stmt2->execute();
    $cat['slides'] = [];
    $sr = $stmt2->get_result();
    while ($s = $sr->fetch_assoc()) $cat['slides'][] = $s;
    $stmt2->close();
    echo json_encode(['success' => true, 'data' => $cat]);
}

/* ───── CREATE ───── */

function createCategory($conn, $d) {
    if (empty($d['name'])) { echo json_encode(['success'=>false,'message'=>'Name required']); return; }
    $stmt = $conn->prepare("INSERT INTO categories (name, icon, sort_order) VALUES (?, ?, ?)");
    $icon = $d['icon'] ?? '';
    $order = (int)($d['sort_order'] ?? 0);
    $stmt->bind_param('ssi', $d['name'], $icon, $order);
    if ($stmt->execute()) echo json_encode(['success'=>true,'id'=>$conn->insert_id,'message'=>'Category created']);
    else echo json_encode(['success'=>false,'message'=>$conn->error]);
    $stmt->close();
}

function createSlide($conn, $d) {
    if (empty($d['category_id']) || empty($d['title']) || empty($d['image_url'])) {
        echo json_encode(['success'=>false,'message'=>'category_id, title, image_url required']); return;
    }
    $stmt = $conn->prepare("INSERT INTO slides (category_id, title, description, image_url, thumbnail_url, sort_order) VALUES (?,?,?,?,?,?)");
    $desc  = $d['description'] ?? '';
    $thumb = $d['thumbnail_url'] ?? $d['image_url'];
    $order = (int)($d['sort_order'] ?? 0);
    $catId = (int)$d['category_id'];
    $stmt->bind_param('issssi', $catId, $d['title'], $desc, $d['image_url'], $thumb, $order);
    if ($stmt->execute()) echo json_encode(['success'=>true,'id'=>$conn->insert_id,'message'=>'Slide created']);
    else echo json_encode(['success'=>false,'message'=>$conn->error]);
    $stmt->close();
}

/* ───── UPDATE ───── */

function updateCategory($conn, $d) {
    if (empty($d['id'])) { echo json_encode(['success'=>false,'message'=>'ID required']); return; }
    $stmt = $conn->prepare("UPDATE categories SET name=?, icon=?, sort_order=? WHERE id=?");
    $icon  = $d['icon'] ?? '';
    $order = (int)($d['sort_order'] ?? 0);
    $id    = (int)$d['id'];
    $stmt->bind_param('ssii', $d['name'], $icon, $order, $id);
    $stmt->execute();
    echo json_encode(['success'=>true,'message'=>'Category updated','affected'=>$stmt->affected_rows]);
    $stmt->close();
}

function updateSlide($conn, $d) {
    if (empty($d['id'])) { echo json_encode(['success'=>false,'message'=>'ID required']); return; }
    $stmt = $conn->prepare("UPDATE slides SET category_id=?, title=?, description=?, image_url=?, thumbnail_url=?, sort_order=? WHERE id=?");
    $catId = (int)$d['category_id'];
    $desc  = $d['description'] ?? '';
    $thumb = $d['thumbnail_url'] ?? $d['image_url'];
    $order = (int)($d['sort_order'] ?? 0);
    $id    = (int)$d['id'];
    $stmt->bind_param('issssii', $catId, $d['title'], $desc, $d['image_url'], $thumb, $order, $id);
    $stmt->execute();
    echo json_encode(['success'=>true,'message'=>'Slide updated','affected'=>$stmt->affected_rows]);
    $stmt->close();
}

/* ───── DELETE ───── */

function deleteCategory($conn, $id) {
    $stmt = $conn->prepare("DELETE FROM categories WHERE id=?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    echo json_encode(['success'=>true,'message'=>'Category deleted','affected'=>$stmt->affected_rows]);
    $stmt->close();
}

function deleteSlide($conn, $id) {
    $stmt = $conn->prepare("DELETE FROM slides WHERE id=?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    echo json_encode(['success'=>true,'message'=>'Slide deleted','affected'=>$stmt->affected_rows]);
    $stmt->close();
}
