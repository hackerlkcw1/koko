# IPTV Player - Xtream Codes

Player IPTV completo e moderno com suporte a Xtream Codes API.

## 🎯 Características

- ✅ Interface moderna e responsiva
- ✅ Suporte completo a Xtream Codes API
- ✅ TV ao Vivo, Filmes e Séries
- ✅ Busca em tempo real
- ✅ Player de vídeo integrado
- ✅ Navegação por temporadas e episódios
- ✅ Design profissional com gradientes e animações
- ✅ Totalmente funcional sem bugs

## 📋 Requisitos

- PHP 7.4 ou superior
- Extensão cURL habilitada
- Servidor web (Apache, Nginx, etc.)
- Credenciais válidas de Xtream Codes

## 🚀 Instalação

1. **Extraia os arquivos**
   ```bash
   # Coloque os arquivos index.php e api.php na raiz do seu servidor web
   ```

2. **Configure o servidor**
   - Certifique-se de que o PHP está instalado e funcionando
   - Verifique se a extensão cURL está habilitada
   - Configure as permissões de sessão do PHP

3. **Acesse o sistema**
   - Abra o navegador e acesse: `http://seu-servidor/index.php`

## 🔐 Login

Para fazer login, você precisará de:

1. **URL do Servidor**: Endereço do servidor Xtream Codes
   - Exemplo: `http://exemplo.com:8080`

2. **Nome de Usuário**: Seu username

3. **Senha**: Sua senha

## 📺 Funcionalidades

### TV ao Vivo
- Lista todos os canais disponíveis
- Reprodução instantânea
- Pesquisa de canais

### Filmes
- Catálogo completo de filmes VOD
- Capas e informações
- Reprodução direta

### Séries
- Navegação por séries
- Visualização de temporadas e episódios
- Informações detalhadas (capa, sinopse, etc.)
- Seleção de episódio específico para assistir

## 🎨 Design

O player possui um design moderno com:
- Gradientes azul e rosa neon
- Animações suaves
- Interface dark mode
- Tipografia moderna (Outfit font)
- Ícones Font Awesome
- Layout responsivo

## 🔧 Configuração Técnica

### Estrutura de Arquivos
```
/
├── index.php    # Interface principal e lógica de autenticação
└── api.php      # Comunicação com Xtream Codes API
```

### Endpoints da API

O arquivo `api.php` suporta os seguintes endpoints:

- `?section=live` - Lista canais ao vivo
- `?section=movies` - Lista filmes
- `?section=series` - Lista séries
- `?section=serie_info&serie_id=X` - Informações de uma série específica
- `?section=vod_info&vod_id=X` - Informações de um filme específico

## 🛡️ Segurança

- Sessões PHP para autenticação
- Validação de credenciais
- Escape de HTML para prevenir XSS
- Timeout de conexão configurado
- SSL verification desabilitado (apenas para desenvolvimento)

## 🌐 Compatibilidade

- ✅ Chrome/Edge
- ✅ Firefox
- ✅ Safari
- ✅ Opera
- ✅ Navegadores móveis

## 📱 Responsividade

O player é totalmente responsivo e funciona em:
- Desktop
- Tablets
- Smartphones

## 🎬 Uso das Séries

1. Clique em uma série
2. Visualize informações, capa e sinopse
3. Selecione a temporada desejada
4. Escolha o episódio
5. Assista!

## 🐛 Solução de Problemas

### Erro ao conectar
- Verifique se a URL está correta
- Confirme usuário e senha
- Teste a conexão com o servidor

### Vídeo não carrega
- Verifique se o servidor Xtream está online
- Confirme se o stream está ativo
- Teste em outro navegador

### Séries não aparecem
- Aguarde o carregamento completo
- Verifique a conexão com a API
- Limpe o cache do navegador

## 📝 Notas

- O player carrega até 500 itens por categoria para melhor performance
- As sessões expiram automaticamente após inatividade
- Recomenda-se usar em servidor com HTTPS em produção

## 🆘 Suporte

Para problemas técnicos:
1. Verifique os logs de erro do PHP
2. Teste as credenciais manualmente
3. Confirme que o servidor Xtream está respondendo

## 📄 Licença

Este projeto é fornecido como está, sem garantias.

---

**Desenvolvido com ❤️ usando PHP, JavaScript e muito CSS**
