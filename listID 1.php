<?php

header("Content-Type: application/json");

$libri = [
    [
        "id" => 1, "titolo" => "Abbaiare Stanca"
    ],
    [
        "id" => 2, "titolo" => "Il Piccolo Principe"
    ],
    [
        "id" => 3, "titolo" => "I Promessi Sposi"
    ]
];

$request_method = $_SERVER["REQUEST_METHOD"];

$input = json_decode(file_get_contents("php://input"), true);

switch ($request_method) {
    case "GET":
        echo json_encode($libri);
        break;

    case "POST":
        $nuovoLibro = [
            "id" => count($libri) + 1,
            "titolo" => $input["titolo"] ?? "Senza titolo"
        ];
        $libri[] = $nuovoLibro;

        echo json_encode([
            "message" => "Libro aggiunto",
            "libro" => $nuovoLibro
        ]);
        break;

    case "PUT":
        $id = $input["id"] ?? null;

        foreach ($libri as &$libro) {
            if ($libro["id"] == $id) {
                $libro["titolo"] = $input["titolo"] ?? $libro["titolo"];

                echo json_encode([
                    "message" => "Libro aggiornato",
                    "libro" => $libro
                ]);
                exit;
            }
        }

        echo json_encode(["message" => "Libro non trovato"]);
        break;

    case "DELETE":
        $id = $input["id"] ?? null;

        foreach ($libri as $key => $libro) {
            if ($libro["id"] == $id) {
                unset($libri[$key]);

                echo json_encode([
                    "message" => "Libro eliminato"
                ]);
                exit;
            }
        }

        echo json_encode(["message" => "Libro non trovato"]);
        break;

    default:
        echo json_encode(["message" => "method not allowed"]);
        break;
}
?>