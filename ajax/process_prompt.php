<?php
/**
 * Process Natural Language Prompt
 * API endpoint for processing user queries
 */

require_once(__DIR__ . '/../includes/load.php');
require_once(__DIR__ . '/../includes/prompt_processor.php');
require_once(__DIR__ . '/../includes/prompt_suggestions.php');

header('Content-Type: application/json');

// Check authentication
global $session;
if (!$session->isUserLoggedIn()) {
    echo json_encode([
        'success' => false,
        'error' => 'Authentication required'
    ]);
    exit;
}

// Get JSON input
$input = json_decode(file_get_contents('php://input'), true);
$query = $input['query'] ?? '';

if (empty($query)) {
    echo json_encode([
        'success' => false,
        'error' => 'Query is required'
    ]);
    exit;
}

try {
    // Process the query
    $processor = new PromptProcessor();
    $result = $processor->process($query);
    
    // Format response
    $response = [
        'success' => true,
        'response' => $result['response'] ?? 'I processed your query.',
        'data' => $result['data'] ?? null,
        'suggestions' => $result['suggestions'] ?? null,
        'actions' => $result['actions'] ?? null
    ];
    
    echo json_encode($response);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => 'An error occurred: ' . $e->getMessage()
    ]);
}
