# Projeto 2

Um pequeno jogo em PHP (linha de comando) que simula uma batalha entre dois jogadores. Cada jogador escolhe um personagem (Guerreiro ou Mago) e alterna turnos atacando ou se curando até que a vida de um deles chegue a zero.

Status: funcional como demo CLI • Linguagem: PHP

## Visão geral rápida
- Execução: CLI (terminal)
- Arquivos principais:
  - `jogo.php` — fluxo do jogo, seleção de personagem e loop de turnos.
  - `personagem.php` — classe abstrata `Personagem` com lógica de vida, cura e dano.
  - `guerreiro.php` — classe `Guerreiro` (herda `Personagem`) com ataque físico.
  - `mago.php` — classe `Mago` (herda `Personagem`) com ataque mágico.

## Requisitos
- PHP 7.4+ (recomendo PHP 8.0+)
- Acesso a um terminal / console
- Nenhuma dependência externa necessária

## Como executar
1. Clone o repositório ou baixe os arquivos.
2. No diretório do projeto, rode:
   php jogo.php
3. Siga as instruções no terminal:
   - Escolha o personagem (1 = Guerreiro, 2 = Mago) para cada jogador.
   - A cada turno, escolha a ação: `1` para Atacar ou `2` para Curar.

Observação: o jogo lê entradas com `fgets(STDIN)`, então deve ser executado em ambiente que ofereça STDIN interativo (terminal).

## Exemplo de jogo (fluxo)
1. Executa `php jogo.php`
2. Prompt: "Jogador 1 escolha seu personagem:"
   - Insira `1` ou `2`
3. Prompt: "Jogador 2 escolha seu personagem:"
   - Insira `1` ou `2`
4. Inicia a batalha, exibindo vida dos jogadores e solicitando ação por turno.
5. O jogo termina quando a vida de um jogador chega a 0 e imprime o vencedor.

## Estrutura do código (resumo)
- `personagem.php`
  - Propriedades: `$nome`, `$vida`, `$vidaMax`
  - Métodos:
    - `__construct($nome, $vida)` — define nome e vida inicial
    - `receberDano($dano)` — subtrai vida e mantém >= 0
    - `curar($valor)` — aumenta vida sem ultrapassar `$vidaMax`
    - `getVida()`, `getNome()`
    - `abstract atacar($inimigo)` — força implementação nas subclasses
- `guerreiro.php`
  - Constrói com vida maior (120)
  - `atacar()` gera dano aleatório entre 10 e 20
- `mago.php`
  - Constrói com vida menor (100)
  - `atacar()` gera dano aleatório entre 15 e 25
- `jogo.php`
  - Função `escolherPersonagem($jogador)` solicita entrada e retorna instância
  - Loop principal controla turnos, mostra vida, solicita ação (atacar/curar) e aplica efeitos

## Observações sobre o design atual
Pontos fortes:
- Código simples, fácil de entender — ótimo para estudo/ensino de OO em PHP.
- Separação básica entre abstração (`Personagem`) e implementações (`Guerreiro`, `Mago`).

Limitações / riscos:
- Entrada do usuário não validada (entradas inesperadas podem causar comportamento indesejado).
- Código não usa `declare(strict_types=1)`, tipagem ou namespaces.
- Sem autoload (uso de `require_once`), sem composer.json.
- Sem testes automatizados nem CI.
- Log/UX limitado ao terminal — mensagens simples.
