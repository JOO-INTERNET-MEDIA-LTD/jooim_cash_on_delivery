# Pagamento à cobrança

Disponibilize pagamento à cobrança com taxas e limites de encomenda configuráveis por transportadora, zona de entrega e moeda.

[English](README.md) · [Slovenčina](README.sk.md) · [Čeština](README.cs.md) · [Deutsch](README.de.md) · [Français](README.fr.md) · [Polski](README.pl.md) · [Español](README.es.md)

[Italiano](README.it.md) · [Português](README.pt.md) · [Nederlands](README.nl.md) · [Dansk](README.da.md) · [Svenska](README.sv.md) · [Norsk bokmål](README.nb.md) · [Suomi](README.fi.md)

[Українська](README.uk.md) · [Български](README.bg.md) · [Hrvatski](README.hr.md) · [Slovenščina](README.sl.md) · [Magyar](README.hu.md) · [Română](README.ro.md) · [Ελληνικά](README.el.md)

[Eesti](README.et.md) · [Latviešu](README.lv.md) · [Lietuvių](README.lt.md) · [Íslenska](README.is.md) · [Lëtzebuergesch](README.lb.md) · [Gaeilge](README.ga.md) · [Malti](README.mt.md)

`jooim_cash_on_delivery` · `v1.00.01`

## Visão geral

Pagamento contra reembolso com uma taxa preservada durante a edição da encomenda.

## Funcionalidades

Aplica-se a primeira regra correspondente. Os montantes usam a moeda predefinida da loja. Os limites de disponibilidade usam produtos após descontos de produto e carrinho, com impostos e sem envio, embrulho de presente ou taxa de pagamento à cobrança. O cálculo da taxa e Sem taxa a partir de usam o total completo do carrinho antes da taxa de pagamento à cobrança. O PrestaShop aplica cupões nativamente; os envios divididos continuam não suportados.

## Versões suportadas

PrestaShop 8.x · PrestaShop 9.x

## Instalação

Faça cópia e teste em pré-produção. Descarregue ZIP de instalação e SHA256 dos anexos GitHub, verifique a soma e carregue pelo gestor de módulos. Não instale Source code ZIP automático.

[GitHub Releases · ZIP / SHA-256](https://github.com/JOO-INTERNET-MEDIA-LTD/jooim_cash_on_delivery/releases/latest)

## Configuração

Cada loja tem regras e produtos de taxa independentes. Selecione uma loja para configurar o pagamento contra reembolso.

**Definições → Regras de pagamento contra reembolso → Adicionar nova regra**

- **Adicionar nova regra**. Adicionar nova regra abre um formulário vazio separado e oculta a tabela.
- **Transportadora**. Escolha a transportadora à qual esta regra se aplica. A referência da transportadora é mantida quando o PrestaShop cria uma nova versão da transportadora. Crie regras separadas para transportadoras diferentes.
- **Zona da transportadora**. Escolha a zona geográfica da morada de entrega. Apenas uma transportadora e zona correspondentes podem selecionar esta regra; prevalece a primeira regra ativa correspondente.
- **Moedas permitidas**. Selecione as moedas ativas nas quais esta regra pode ser disponibilizada. Tem de selecionar pelo menos uma moeda; uma seleção vazia não corresponde a nenhuma moeda. Os limiares monetários continuam a utilizar a moeda predefinida da loja.
- **Ativo**. Ativado torna esta regra elegível. Desativado preserva a regra, mas exclui-a da correspondência na finalização da compra. Verifique a ordem das regras quando várias corresponderem.

- **Tipo de taxa**. Escolha uma taxa fixa ou uma percentagem. A base é o total do carrinho após descontos, incluindo impostos, envio e embrulho para presente, sem a taxa de pagamento à cobrança; os limites de disponibilidade são calculados separadamente apenas sobre os produtos. A taxa nominal é apresentada junto ao método de pagamento à cobrança no checkout. A encomenda é confirmada com o botão habitual da loja, sem outra página de confirmação do módulo.
  - **Montante fixo**. Adicione a taxa monetária introduzida.
  - **Percentagem**. Calcule a percentagem introduzida da base elegível do carrinho; 2 significa dois por cento.
- **Taxa**. Introduza um valor não negativo para Valor fixo ou uma percentagem de 0 a 100 para Percentagem. São aceites até seis casas decimais.
- **Grupo de regras fiscais da taxa**. Selecione o grupo de regras fiscais existente no PrestaShop para a taxa; Sem imposto não aplica qualquer grupo fiscal. As regras fiscais determinam o imposto resultante da taxa, não este manual.
- **A taxa introduzida inclui impostos**. Ativado considera a taxa introduzida com impostos incluídos. Desativado considera-a sem impostos. Escolha o grupo de regras fiscais correspondente e verifique o preço resultante na finalização da compra.

- **Disponibilizar a partir de**. Total mínimo de produtos para oferecer pagamento à cobrança, incluindo impostos e após descontos nativos de produto e cupões do carrinho. Envio, embrulho de presente e produtos do serviço de pagamento à cobrança são excluídos. Introduza o montante na moeda predefinida da loja selecionada. O mínimo exato é permitido; zero desativa um limite inferior positivo. Exemplo: um mínimo de 15 EUR e produtos descontados no valor de 10 EUR não disponibilizam pagamento à cobrança, mesmo que o envio aumente o total da encomenda.
- **Disponibilizar até (0 = sem limite)**. Total máximo de produtos para oferecer pagamento à cobrança, com a mesma base do mínimo: apenas produtos com descontos e impostos. O máximo exato é permitido; um montante superior oculta o pagamento à cobrança. Introduza o montante na moeda predefinida da loja. Zero significa ilimitado; um máximo positivo não pode ser inferior ao mínimo. Os limites e cupões são novamente verificados na confirmação da encomenda.
- **Grátis a partir de (0 = desativado)**. Ao atingir este total do carrinho após descontos, incluindo impostos, envio e embrulho para presente, sem a taxa de pagamento à cobrança, a regra correspondente não cobra essa taxa. Zero desativa o limite de isenção da taxa, não a regra.

- **Guardar**. Guardar valida a regra aberta, guarda-a para a loja selecionada e mostra novamente a tabela. Alterar apenas campos ou interruptores não guarda nada. Voltar às regras descarta as alterações não guardadas.
- **Editar**. O ícone de lápis na linha de uma regra abre o respetivo formulário preenchido sem a tabela. Guardar atualiza essa regra na posição existente e não cria uma cópia. Se outro administrador alterar a lista, atualize-a antes de guardar.
- **Eliminar a regra selecionada**. O ícone de eliminação na linha selecionada abre uma janela de confirmação. A confirmação elimina definitivamente apenas essa regra da loja selecionada; Cancelar ou a tecla Escape mantém-na inalterada. As restantes regras conservam a ordem. Atualize a lista se tiver sido alterada noutro separador do navegador.
- **Voltar às regras**. Voltar às regras mostra novamente a tabela sem guardar o formulário aberto. As alterações não guardadas são descartadas.

**Manual**. Procure o mesmo separador e nome de definição que aparecem no formulário de configuração. Cada entrada explica o efeito, o que introduzir e as opções disponíveis. Altere as definições de uma loja e utilize depois o botão Guardar dessa secção.

## Utilização

Pague o total da encomenda à transportadora no momento da entrega.

**Estado inicial da encomenda não paga**. O módulo usa automaticamente o estado Encomenda à cobrança em todas as encomendas à cobrança, incluindo regras existentes. Confirma a encomenda sem a marcar como paga, ativa notificações ao cliente e atribui o modelo do sistema order_conf. Não é possível escolher outro estado aqui. As lojas partilham este estado; as encomendas existentes não mudam.

## Testes e verificação

Numa loja de testes, faça uma encomenda com pagamento à cobrança como convidado e outra com uma conta. Teste os limites exatos, um cupão, um carrinho abaixo do mínimo e uma encomenda sem taxa. Confirme o total, a linha da taxa, o estado por pagar, a fatura e os e-mails.

## Resolução de problemas

Se a opção não aparecer, verifique a loja, a ativação e a ordem das regras, a transportadora, a zona, a moeda e o valor dos produtos após os descontos. Se a encomenda não for criada, recarregue a página de pagamento e tente novamente com o carrinho atualizado. Consulte o último registo do módulo em Parâmetros avançados → Registos.

## Atualizações

Faça cópia, teste o ZIP aprovado e repita a aceitação. A verificação de versões não instala atualizações automaticamente.

## Licença

[MIT License](LICENSE)

Módulo PrestaShop por [joobox.eu](https://joobox.eu/)

## Autor e apoio

Este módulo GitHub gratuito não inclui apoio técnico individual. Instalação, configuração, testes produtivos, atualizações e resolução de problemas são serviços pagos Joobox PrestaShop Cloud ou acordados com JOO INTERNET MEDIA LTD.

[Joobox PrestaShop Cloud](https://support.joobox.eu) · [GitHub](https://github.com/JOO-INTERNET-MEDIA-LTD/jooim_cash_on_delivery)

[English · Technical reference](README.md#technical-reference)
