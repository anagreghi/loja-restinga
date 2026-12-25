# Restinga, loja WooCommerce de demonstração

Loja de moda praia com tema e plugin próprios, sem construtor de páginas. A marca, os produtos e os preços são fictícios, e nenhum pedido é cobrado.

**[Abrir a loja no navegador](https://playground.wordpress.net/?mode=seamless&blueprint-url=https://raw.githubusercontent.com/greghiapm/loja-restinga/main/blueprint.json)**

O link monta um WordPress completo no navegador pelo WordPress Playground. A primeira abertura leva cerca de um minuto, e cada visitante tem a sua própria cópia.

![Página inicial](telas/inicio.png)

## O que tem

- **Coleção** com filtro por peça, cor e tamanho. O cartão mostra a cor filtrada.
- **Página do produto** com cor e tamanho em botões, aviso de esgotado, fotos por cor, tabela de medidas e cálculo de entrega pelo CEP.
- **Carrinho** com cupom e quanto falta para o frete grátis. Cupom de teste: `PRIMEIRAONDA`.
- **Checkout** com CPF validado, bairro, preço e prazo por CEP e 5% de desconto no Pix.
- **Celular, teclado e leitor de tela** considerados em todas as telas.

## Como está dividido

- `restinga/`: tema. Só aparência e templates.
- `restinga-loja/`: plugin. Frete, pagamento, checkout, medidas e catálogo de exemplo. As regras continuam valendo se o tema mudar.
- `dist/`: os dois em .zip, prontos para instalar no painel do WordPress.
- `blueprint.json`: receita da demonstração.

## Instalar em um WordPress

1. Instale e ative o WooCommerce.
2. Envie `dist/restinga-loja.zip` em Plugins e `dist/restinga.zip` em Aparência, Temas.
3. Para criar o catálogo de exemplo: `wp eval 'restinga_semear();'`. Use apenas em um site novo, porque o comando altera as configurações da loja.

## Limites

Os pagamentos são simulados. Em uma loja real, entram o plugin oficial do meio de pagamento e a tabela ou API da transportadora.

## Licença

Código sob GPL 2.0 ou posterior. Fontes Anybody e Figtree sob SIL Open Font License.
