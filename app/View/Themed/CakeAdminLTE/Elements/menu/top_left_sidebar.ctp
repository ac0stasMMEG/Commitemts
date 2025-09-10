<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    </head>
    <body class="hold-transition skin-blue sidebar-collapse sidebar-mini">
        <div class="wrapper">
            <header class="main-header"></header>
            <div class="content-wrapper">
                <div class="header">
                    <div class="col-lg-2 col-xs-offset-3">
                        <?php echo $this->Html->image('header_mmeg.png', array('style' => 'width:120px')); ?>
                    </div>
                    <div class="navbar-custom-menu">
                        <a href="<?php echo Router::url('/', true).'users/login'; ?>"><?php echo __('Ir al Sistema'); ?></a>
                    </div>
                </div>
                <section class="content">
                    <?php echo $this->Session->flash(); ?>
                    <?php echo $this->fetch('content'); ?>
                </section>
            </div>
        </div>
    </body>
    <footer>
        <div class="footer_1">
            <div class="col-lg-2 col-xs-offset-1">
                <?php echo $this->Html->image('footer.png', array('style' => 'width:300px')); ?>
            </div><br>
            <div class="col-lg-3 col-xs-offset-5 text-center">
                <?php
                echo $this->Html->image('facebook.png', array('style' => 'width:30px', 'class' => 'rrss', 'url' => 'https://www.facebook.com/MinMujeryEG'));
                echo $this->Html->image('instagram.png', array('style' => 'width:30px', 'class' => 'rrss', 'url' => 'https://www.instagram.com/MinMujeryEG'));
                echo $this->Html->image('twitter.png', array('style' => 'width:30px', 'class' => 'rrss', 'url' => 'https://twitter.com/MinMujeryEG'));
                echo $this->Html->image('youtube.png', array('style' => 'width:30px', 'class' => 'rrss', 'url' => 'https://www.youtube.com/@MinMujeryEG'));
                echo $this->Html->image('linkedin.png', array('style' => 'width:30px', 'class' => 'rrss', 'url' => 'https://www.linkedin.com/company/ministerio-de-la-mujer-y-la-equidad-de-g%C3%A9nero/'));
                echo $this->Html->image('tiktok.png', array('style' => 'width:30px', 'class' => 'rrss', 'url' => 'https://www.tiktok.com/@minmujeryeg'));
                ?><br>
                <p class="white"><?php echo __('Revisa nuestras redes para estar informada'); ?></p>
            </div>
        </div>
        <div class="footer_2">
            <p class="white"><?php echo __('Catedral 1401 Piso 3, Santiago de Chile. Teléfono: +56 225 196 400'); ?></p>
        </div>
        <?php echo $this->element('sql_dump'); ?>
    </footer>
</html>