<?php

header("content-type: application/json");

$f = "products.json";

if (!file_exists($f)) {
    file_put_contents($f, json_encode([]));
}

$p = json_decode(file_get_contents($f), true);

function res($d, $s = 200) {
    http_response_code($s);
    echo json_encode($d);
    exit;
}

function v($d, $u = false) {

    $e = [];

    if (!$u || array_key_exists('name', $d)) {
        if (!isset($d['name']) || trim($d['name']) === '') {
            $e['name'] = "name required";
        } elseif (!is_string($d['name'])) {
            $e['name'] = "name should be string";
        } elseif (strlen($d['name']) > 255) {
            $e['name'] = "name too long";
        }
    }

    if (isset($d['description']) && !is_string($d['description'])) {
        $e['description'] = "desc should be string";
    }

    if (!$u || array_key_exists('price', $d)) {
        if (!isset($d['price'])) {
            $e['price'] = "price required";
        } elseif (!is_numeric($d['price'])) {
            $e['price'] = "price should be number";
        } elseif ($d['price'] <= 0) {
            $e['price'] = "price must be > 0";
        }
    }

    if (!$u || array_key_exists('quantity', $d)) {
        if (!isset($d['quantity'])) {
            $e['quantity'] = "qty required";
        } elseif (!is_int($d['quantity'])) {
            $e['quantity'] = "qty must be int";
        } elseif ($d['quantity'] < 0) {
            $e['quantity'] = "qty can't be -ve";
        }
    }

    return $e;
}

$m = $_SERVER['REQUEST_METHOD'];
$u = strtok($_SERVER['REQUEST_URI'], '?');

$pr = explode('/', trim($u, '/'));
$id = $pr[1] ?? null;

$in = json_decode(file_get_contents("php://input"), true);

// create
if ($m === 'POST' && $pr[0] === 'products') {

    $err = v($in);

    if (!empty($err)) {
        res([
            "status" => "error",
            "msg" => "validation fail",
            "err" => $err
        ], 400);
    }

    $np = [
        "id" => count($p) + 1,
        "name" => $in['name'],
        "description" => $in['description'] ?? "",
        "price" => $in['price'],
        "quantity" => $in['quantity']
    ];

    $p[] = $np;

    file_put_contents($f, json_encode($p, JSON_PRETTY_PRINT));

    res([
        "status" => "ok",
        "msg" => "created",
        "data" => $np
    ], 201);
}

// get
if ($m === 'GET' && $pr[0] === 'products' && $id) {

    foreach ($p as $x) {
        if ($x['id'] == $id) {
            res([
                "status" => "ok",
                "data" => $x
            ]);
        }
    }

    res([
        "status" => "error",
        "msg" => "not found"
    ], 404);
}

// update
if ($m === 'PUT' && $pr[0] === 'products' && $id) {

    foreach ($p as &$x) {

        if ($x['id'] == $id) {

            $err = v($in, true);

            if (!empty($err)) {
                res([
                    "status" => "error",
                    "msg" => "validation fail",
                    "err" => $err
                ], 400);
            }

            foreach ($in as $k => $val) {
                $x[$k] = $val;
            }

            file_put_contents($f, json_encode($p, JSON_PRETTY_PRINT));

            res([
                "status" => "ok",
                "msg" => "updated",
                "data" => $x
            ]);
        }
    }

    res([
        "status" => "error",
        "msg" => "not found"
    ], 404);
}

// fallback
res([
    "status" => "error",
    "msg" => "wrong route"
], 404);