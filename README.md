# Passaporte.io

Sistema simples de gerenciamento e inscrição de eventos feito em Laravel, Tailwind e DaisyUI.

O projeto separa os usuários entre Organizadores (que criam os eventos, editam e controlam as vagas) e Participantes (que filtram por categoria, garantem a vaga e geram o código do voucher).

- PHP / Laravel
- SQLite
- Tailwind CSS e DaisyUI

Etapas de desenvolvimento:

Levantamento de requisitos e modelagem das tabelas de usuários, eventos e inscrições.

Configuração do ambiente Laravel e estruturação das migrations e tabelas pivô no SQLite.

Implementação das regras de autenticação e separação de rotas por nível de acesso (middleware).

Desenvolvimento dos controllers para a lógica de criação de eventos e registro de participantes.

Construção das views utilizando Blade templates estilizados com componentes do DaisyUI.

Fase de testes locais de fluxo de vagas, uploads de arquivos e validação de cupons.