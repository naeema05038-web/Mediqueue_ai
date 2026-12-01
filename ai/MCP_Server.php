<?php
// ai/MCP_Server.php

class MCP_Server {
    private $pdo;
    
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function executeTool($toolName, $parameters) {
        $this->logToolCall($toolName, $parameters);

        if ($toolName === 'create_token') {
            return $this->createToken($parameters);
        } 
        
        return ["error" => "Tool not found"];
    }

    private function createToken($params) {
        $patientId = $params['patient_id'];
        $serviceId = $params['service_id'];
        $urgency = $params['urgency'];
        $symptoms = $params['symptoms'];

        $stmt = $this->pdo->query("SELECT MAX(token_number) as max_token FROM tokens WHERE DATE(created_at) = CURDATE()");
        $row = $stmt->fetch();
        $newTokenNumber = $row['max_token'] ? $row['max_token'] + 1 : 1;

        $stmt = $this->pdo->prepare("INSERT INTO tokens (patient_id, service_id, token_number, symptoms, urgency, status) VALUES (?, ?, ?, ?, ?, 'waiting')");
        $stmt->execute([$patientId, $serviceId, $newTokenNumber, $symptoms, $urgency]);

        return [
            "status" => "success",
            "token_number" => $newTokenNumber,
            "message" => "AI successfully created token using MCP Tool."
        ];
    }

    private function logToolCall($toolName, $parameters) {
        $stmt = $this->pdo->prepare("INSERT INTO mcp_logs (agent_name, tool_called, parameters, status) VALUES ('UrgencyScorerAgent', ?, ?, 'success')");
        $stmt->execute([$toolName, json_encode($parameters)]);
    }
}
?>