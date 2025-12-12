<?php
header('Content-Type: application/json');

// Connect to DB
$conn = new mysqli("localhost", "root", "", "inventory_system");
if ($conn->connect_error) {
    echo json_encode(['reply' => '❌ Database connection failed.']);
    exit;
}

// Capture user message
$data = json_decode(file_get_contents('php://input'), true);
$message = strtolower(trim($data['message'] ?? ''));

// 🧠 Check if it's a stock query
if (preg_match('/stock\s+of\s+(.+)/i', $message, $matches)) {
    $product_name = $conn->real_escape_string($matches[1]);

    $sql = "SELECT quantity FROM products WHERE LOWER(name) LIKE '%$product_name%' LIMIT 1";
    $result = $conn->query($sql);

    if ($row = $result->fetch_assoc()) {
        echo json_encode([
            'reply' => "📦 Stock for **" . ucfirst($matches[1]) . "**: " . $row['quantity'] . " units."
        ]);
    } else {
        echo json_encode(['reply' => "❌ Product '$product_name' not found in inventory."]);
    }
    $conn->close();
    exit;
}

// 🤖 Else, use OpenRouter for AI chat
$curl = curl_init();
curl_setopt_array($curl, [
    CURLOPT_URL => "https://openrouter.ai/api/v1/chat/completions",
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_HTTPHEADER => [
        "Authorization: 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",
        "Content-Type: application/json"
    ],
    CURLOPT_POSTFIELDS => json_encode([
        "model" => "openai/gpt-3.5-turbo",
        "messages" => [
            ["role" => "system", "content" => "You are a helpful assistant for inventory management. Reply clearly."],
            ["role" => "user", "content" => $message]
        ]
    ])
]);

$response = curl_exec($curl);
curl_close($curl);

$resp = json_decode($response, true);
$reply = $resp['choices'][0]['message']['content'] ?? "❌ Sorry, I couldn't generate a response.";

echo json_encode(['reply' => $reply]);
