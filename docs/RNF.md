# Requisitos Não Funcionais (RNF) - TechOS

- **RNF01 [Desempenho]:** Endpoints da API devem responder em até 250ms sob 50 requisições simultâneas.
- **RNF02 [Segurança OWASP]:** Senhas armazenadas com hash bcrypt/password_hash (custo >= 10).
- **RNF03 [Segurança JWT]:** Rotas privadas exigem token Bearer JWT com expiração de 8 horas.
- **RNF04 [Acessibilidade WCAG 2.1]:** Contraste mínimo de 4.5:1 e navegação completa via teclado.
- **RNF05 [Confiabilidade]:** O sistema deve manter alta disponibilidade de 99,9% durante o horário comercial.
- **RNF06 [Manutenibilidade]:** O código-fonte deve seguir o padrão MVC com cobertura mínima de testes de 70%.
- **RNF07 [Portabilidade]:** A interface web deve ser compatível com os principais navegadores modernos (Chrome, Firefox, Edge).
- **RNF08 [Compatibilidade]:** A API RESTful deve suportar clientes web e mobile através de payloads padronizados em JSON.
