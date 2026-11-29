<?php
session_start();
header("Content-Type: application/json");

if (!isset($_SESSION["user"])) {
    http_response_code(401);
    echo json_encode(["error" => "Not logged in"]);
    exit;
}

$file = __DIR__ . "/data/students.json";
$students = json_decode(file_get_contents($file), true);

if (!is_array($students)) {
    http_response_code(500);
    echo json_encode(["error" => "Could not read student data"]);
    exit;
}

$search     = isset($_GET["search"]) ? trim($_GET["search"]) : "";
$department = isset($_GET["department"]) ? trim($_GET["department"]) : "";
$sort       = isset($_GET["sort"]) ? $_GET["sort"] : "name";
$dir        = (isset($_GET["dir"]) && $_GET["dir"] === "desc") ? "desc" : "asc";

// Only allow known columns for sorting
if (!in_array($sort, ["name", "department", "email"], true)) {
    $sort = "name";
}

// Filter by name and department
$results = array_filter($students, function ($s) use ($search, $department) {
    $nameMatch = $search === "" || stripos($s["name"], $search) !== false;
    $deptMatch = $department === "" || $s["department"] === $department;
    return $nameMatch && $deptMatch;
});

// Sort
$results = array_values($results);
usort($results, function ($a, $b) use ($sort, $dir) {
    $cmp = strcasecmp($a[$sort], $b[$sort]);
    return $dir === "desc" ? -$cmp : $cmp;
});

echo json_encode($results);