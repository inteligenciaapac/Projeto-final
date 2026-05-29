<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

$mensagem = $_POST['mensagem'] ?? '';

if(empty($mensagem)){
    exit("Mensagem vazia");
}

/* SUA API KEY */
$apiKey = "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
";

/* Dados da conversa */
$dados = [
    "model" => "gpt-4.1-mini",
    "messages" => [
        [
            "role" => "system",
            "content" => "Você é o assistente virtual da Ouvidoria Universitária. Responda de forma educada, objetiva e curta."
        ],
        [
            "role" => "user",
            "content" => $mensagem
        ]
    ]
];

/* Converte para JSON */
$json = json_encode($dados, JSON_UNESCAPED_UNICODE);

if($json === false){
    exit("Erro JSON: " . json_last_error_msg());
}

/* CURL */
$ch = curl_init();

curl_setopt_array($ch, [
    CURLOPT_URL => "https://api.openai.com/v1/chat/completions",
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_HTTPHEADER => [
        "Content-Type: application/json",
        "Authorization: Bearer " . $apiKey,
        "Content-Length: " . strlen($json)
    ],
    CURLOPT_POSTFIELDS => $json
]);

$resposta = curl_exec($ch);

/* Erro CURL */
if(curl_errno($ch)){
    exit("Erro CURL: " . curl_error($ch));
}

curl_close($ch);

/* Debug opcional */
$resultado = json_decode($resposta, true);

if(isset($resultado['error'])){
    exit("Erro API: " . $resultado['error']['message']);
}

/* Resposta da IA */
echo $resultado['choices'][0]['message']['content'] ?? "Sem resposta";
?>