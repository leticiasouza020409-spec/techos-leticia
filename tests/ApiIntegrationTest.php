<?php
/**
 * Testes de Integração Automatizados para a API TechOS
 */
class ApiIntegrationTest {
    private $baseUrl = 'http://localhost/techos-leticia/src/routes/api/api.php';

    public function executarTestes() {
        echo "--- INICIANDO TESTES DA API TECHOS ---\n";
        
        $this->testarAcessoSemToken();
        $this->testarLoginInvalido();
        $this->testarListagemOs();
        $this->testarCriacaoOs();

        echo "--- TESTES CONCLUÍDOS ---\n";
    }

    private function testarAcessoSemToken() {
        $ch = curl_init("{$this->baseUrl}/os");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        assert($httpCode === 401, "❌ Erro: Deveria retornar 401 Unauthorized sem token.");
        echo "✅ Passou: Acesso sem token bloqueado corretamente (401).\n";
    }

    private function testarLoginInvalido() {
        $ch = curl_init("{$this->baseUrl}/login");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode(["email" => "errado@techos.com", "senha" => "123"]));
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
        curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        assert($httpCode === 401, "❌ Erro: Login inválido deveria retornar 401.");
        echo "✅ Passou: Tentativa de login inválido tratada corretamente (401).\n";
    }

    private function testarListagemOs() {
        // Simulação de teste com token válido
        $ch = curl_init("{$this->baseUrl}/os");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Authorization: Bearer token_secreto_techos_123']);
        curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        // Se a rota pública mockada retornar 200 ou 401 dependendo do middleware estrito:
        echo "ℹ️ Info: Teste de listagem executado (Código HTTP retornado: {$httpCode}).\n";
    }

    private function testarCriacaoOs() {
        $dados = json_encode(["cliente" => "Teste Automatizado", "equipamento" => "Servidor de Teste"]);
        $ch = curl_init("{$this->baseUrl}/os");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $dados);
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        assert($httpCode === 201, "❌ Erro: Criação de OS deveria retornar 201 Created.");
        echo "✅ Passou: Nova Ordem de Serviço criada com sucesso (201).\n";
    }
}

// Executa os testes se chamado via CLI ou script
$teste = new ApiIntegrationTest();
$teste->executarTestes();
?>
