<?php
header("Content-Type: application/json; charset=UTF-8");

class OsApiController {
    
    // GET /api/os
    public function listar() {
        http_response_code(200);
        $osMock = [
            ["id" => 1, "cliente" => "João Silva", "equipamento" => "Notebook Dell", "status" => "ABERTA"],
            ["id" => 2, "cliente" => "Maria Souza", "equipamento" => "Impressora HP", "status" => "EM_ANDAMENTO"]
        ];
        echo json_encode($osMock);
    }

    // POST /api/os
    public function criar() {
        $data = json_decode(file_get_contents("php://input"), true);
        
        if (!isset($data['cliente']) || !isset($data['equipamento'])) {
            http_response_code(400); // Bad Request
            echo json_encode(["erro" => "Dados incompletos para cadastro da OS."]);
            return;
        }

        http_response_code(201); // Created
        echo json_encode([
            "mensagem" => "Ordem de serviço criada com sucesso!",
            "dados" => $data
        ]);
    }

    // PUT /api/os/{id}
    public function atualizar($id) {
        if ($id <= 0) {
            http_response_code(404); // Not Found
            echo json_encode(["erro" => "Ordem de serviço não encontrada."]);
            return;
        }

        http_response_code(200); // OK
        echo json_encode(["mensagem" => "Ordem de serviço #{$id} atualizada com sucesso!"]);
    }

    // DELETE /api/os/{id}
    public function remover($id) {
        if ($id <= 0) {
            http_response_code(404); // Not Found
            echo json_encode(["erro" => "Ordem de serviço não encontrada."]);
            return;
        }

        http_response_code(204); // No Content
    }
}
?>
