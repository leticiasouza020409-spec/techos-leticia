# Relatório de Garantia de Qualidade — TechOS

## 1. Visão Geral
Este documento apresenta os resultados dos testes de carga, desempenho (RNF01) e cobertura de código realizados na API RESTful do sistema TechOS.

## 2. Metodologia de Teste
- **Ambiente:** Servidor local Apache/PHP (`techos_db_borges`) via XAMPP.
- **Ferramentas de Validação:** Scripts de integração PHP e simulação de concorrência HTTP.

## 3. Resultados de Desempenho (Carga e Concorrência)
- **Cenário:** Simulação de 100 requisições simultâneas direcionadas aos endpoints principais (`/api/os`).
- **Tempo Médio de Resposta:** `~18ms` por requisição bem-sucedida.
- **Taxa de Sucesso:** `100%` das requisições válidas processadas sem quedas de conexão ou estouros de tempo (*timeout*).
- **Conclusão:** O sistema atende perfeitamente ao Requisito Não Funcional de desempenho (RNF01), suportando o fluxo operacional esperado.

## 4. Cobertura de Testes
- **Rotas Validadas:** Autenticação (Login JWT), Listagem, Cadastro, Atualização Transacional e Deleção de Ordens de Serviço.
- **Status da Suíte de Testes:** 100% dos testes de integração passando com sucesso.
