<?php
$title = "Contato | Seu site ";
$active = "contato";
$alternativeUrl = false;
$content = "Descrição aqui";
include "header.php"; ?>
<!--Conteudo-->
<div class="row">
    <div class="container">
        <div class="col s12 center-align">
            <h3>
                Fale conosco
            </h3>
            <h6>
                Preencha os campos abaixo e retornaremos em breve
            </h6>
        </div>
    </div>
</div>
<div class="row" style="padding: 30px 0;margin-bottom: 0;">
    <div class="container spaced-section">
        <div class="col s12 m5">
            <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d14615.801678094!2d-46.663727!3d-23.677731!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x29319591b02dbcd8!2sredeW%20-%20Criamos%20seu%20site%20gr%C3%A1tis!5e0!3m2!1spt-BR!2s!4v1571136247503!5m2!1spt-BR!2s" style="border:0;width: 100%;" height="300" frameborder="0" style="border:0" allowfullscreen></iframe>
            <p style="margin-top: 20px;">
                <b>Endereço:</b>
                R.Sua Rua, 000 - Seu Bairro <br />
                São Paulo - SP, (CEP)
            </p>
        </div>
        <div class="col s12 m7">
            <div class="row center-align">
                <form id="envia-email-form" action="" method="post" class="col s12">
                    <div class="input-field col s12">
                        <i class="material-icons prefix fa fa-user-circle" style="color: #eb268f" aria-hidden="true"></i>
                        <input name="nomeremetente" title="Nome" type="text" class="validate" required />
                        <label for="nomeremetente">Nome</label>
                    </div>
                    <div class="input-field col s12">
                        <i class="material-icons prefix fa fa-envelope" style="color: #eb268f" aria-hidden="true"></i>
                        <input name="emailremetente" title="Email" type="text" class="validate" required>
                        <label for="emailremetente" data-error="E-mail invalido" data-success="E-mail valido">Email</label>
                    </div>
                    <div class="input-field col s12">
                        <i class="material-icons prefix fa fa-phone" style="color: #eb268f" aria-hidden="true"></i>
                        <input name="telefoneremetente" title="Telefone" type="text" class="validate" required>
                        <label for="telefoneremetente">Telefone</label>
                    </div>
                    <div class="input-field col s12">
                        <i class="material-icons prefix fa fa-commenting" style="color: #eb268f" aria-hidden="true"></i>
                        <textarea name="mensagem" class="materialize-textarea validate" required></textarea>
                        <label for="mensagem">Mensagem</label>
                    </div>
                    <!--
                                            <div class="input-field col s12 captcha">
                                                <div class="g-recaptcha" data-sitekey="6LdzPyIUAAAAAHjmz3GgGR844JE88p2Wu4RhU5Ep"></div>
                                            </div>
                                            -->
                    <button class="btn waves-effect waves-light black" style="margin-top: 20px;" type="submit" name="action">Enviar
                        <i class="material-icons right"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
<!--Conteudo-->
<!-- end page content -->
<?php include "footer.php"; ?>