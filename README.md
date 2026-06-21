# Projeto Shut

<p align="center">
  <img src="imagens/teste/shut.jpeg" alt="Shutdown Logo" width="300px">
</p>

<p align="center">
  <strong>Desenvolvido por Rodrigo (RodCL-Dev)</strong>
</p>

<p align="center">
  <a href="#-autor">Autor</a> •
  <a href="#-sobre-o-projeto">Sobre</a> •
  <a href="#-tecnologias-utilizadas">Tecnologias</a> •
  <a href="#-funcionalidades">Funcionalidades</a> •
  <a href="#-como-executar-o-projeto">Como Executar</a> 
</p>

---

## 👤 Autor

* **Desenvolvedor:** Rodrigo / **RodCL-Dev**
* **GitHub:** [github.com/RodCL-Dev](https://github.com/RodCL-Dev)
* **Perfil Institucional:** Desenvolvedor focado em arquitetura web segura, infraestrutura local de servidores e design responsivo.

---

##  Sobre o Projeto

O **Shutdown** é uma plataforma web institucional focada na apresentação de **Soluções Avançadas em Cibersegurança e Investigação**. O sistema foi projetado com uma arquitetura modularizada utilizando PHP para reutilização de componentes (como cabeçalhos e rodapés unificados) e uma interface moderna e responsiva voltada para a experiência do usuário (UX).

---

##  Tecnologias Utilizadas

O projeto foi construído utilizando as seguintes tecnologias e ferramentas:

* **PHP 8.2+**: Utilizado para a lógica estrutural, modularização de páginas (`include`) e processamento dinâmico de dados.
* **Materialize CSS**: Framework front-end baseado em *Material Design* para garantir um visual elegante, transições suaves (como o efeito zoom no slider) e total responsividade.
* **JavaScript / jQuery / Slick**: Implementação de comportamento dinâmico na interface, efeitos de carrossel e sliders interativos.
* **Apache & MySQL (Ambiente XAMPP/LAMPP)**: Servidor web local configurado em ambiente Linux para testes e processamento dos scripts PHP.

---

##  Funcionalidades

- [x] **Arquitetura Modular:** Separação estrutural de arquivos (`header.php`, `footer.php`, `index.php`) otimizando a manutenção do código.
- [x] **Slider Responsivo:** Banner principal com efeito de zoom fluido (`efectZoom`) adaptável a qualquer resolução de tela.
- [x] **Backend de Contato:** Módulo estruturado em PHP para envio e gerenciamento de mensagens institucionais (`envia-email.php`).
- [x] **SEO Otimizado:** Arquivos `sitemap.xml` e `robots.txt` inclusos nativamente para indexação em motores de busca.

---

##  Como Executar o Projeto

Para rodar este projeto localmente, é necessário um ambiente que suporte servidores Apache e processamento PHP (como o XAMPP/LAMPP).

### Pré-requisitos
* Git instalado
* Servidor Web local (XAMPP ou LAMPP)

### Passos para instalação (Ambiente Linux/Unix)

1. Clone o repositório diretamente dentro do diretório do seu servidor local:
```bash
   cd /opt/lampp/htdocs/
   git clone [https://github.com/RodCL-Dev/shut.git](https://github.com/RodCL-Dev/shut.git)
