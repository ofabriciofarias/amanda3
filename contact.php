<?php 
include 'includes/header.php'; 
?>

<main>
    <section class="page-header">
        <div class="container">
            <h1>Contato</h1>
        </div>
    </section>

    <section class="contact-form-section">
        <div class="container">
            <div class="contact-grid">
                <div class="contact-form">
                    <h2>Envie uma mensagem</h2>
                    <p>Pode usar o formulário abaixo para qualquer questão ou para agendar a sua primeira consulta. Responderei assim que possível.</p>
                    <form action="#" method="post">
                        <div class="form-group">
                            <label for="name">Nome</label>
                            <input type="text" id="name" name="name" required>
                        </div>
                        <div class="form-group">
                            <label for="email">Email</label>
                            <input type="email" id="email" name="email" required>
                        </div>
                        <div class="form-group">
                            <label for="message">Mensagem</label>
                            <textarea id="message" name="message" rows="6" required></textarea>
                        </div>
                        <button type="submit" class="btn">Enviar Mensagem</button>
                    </form>
                </div>
                <div class="contact-info-block" style="background: #fff; padding: 40px; border-radius: 10px;">
                    <h2>Informações de Contato</h2>
                    <p><strong>Email:</strong><br> amanda.psicologia@email.com</p>
                    <p><strong>Telefone (WhatsApp):</strong><br> +351 123 456 789</p>
                    <p><strong>Horário de Atendimento:</strong><br> Segunda a Sexta, das 9h às 20h.</p>
                    <div class="social-links" style="margin-top: 30px;">
                        <a href="#" target="_blank"><img src="/amanda2/assets/img/whatsapp-icon.png" alt="WhatsApp"></a>
                        <a href="#" target="_blank"><img src="/amanda2/assets/img/instagram-icon.jpg" alt="Instagram"></a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<?php 
include 'includes/footer.php'; 
?>