<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="es" lang="es">
<head>
    <title><?= APP_NAME ?></title>
    <meta http-equiv="content-type" content="text/html;charset=utf-8" />
    <link rel="stylesheet" href="/frontcss/style.css" type="text/css" />
    <link href="/css/dropdown/dropdown.css" media="screen" rel="stylesheet" type="text/css" />
    <link href="/css/dropdown/themes/nvidia.com/default.advanced.css" media="screen" rel="stylesheet" type="text/css" />
    <script type="text/javascript" src="/js/jquery/jquery.js"></script>
    <script type="text/javascript" src="/js/jquery/jquery.dropdown.js"></script>
</head>
<body>
<div id="body-margin">

    <div id="header">
        <div id="logo"></div>
    </div>

    <div id="navcontainerMenu">
        <ul class="dropdown dropdown-horizontal">
            <li style="background:#0007ea url(/menuPrincipal/gradient.gif) repeat-x;">
                <a href="/importar">SubirHojaISP</a>
            </li>
            <li style="background:#0007ea url(/menuPrincipal/gradient.gif) repeat-x;">
                <a href="/nota">GenHojaiCP</a>
            </li>
            <li style="background:#0007ea url(/menuPrincipal/gradient.gif) repeat-x;">
                <a href="/exportar/nota-cp" class="dir">ExpHojaiCP</a>
            </li>
            <li style="background:#0007ea url(/menuPrincipal/gradient.gif) repeat-x;">
                <a href="/exportar/nota-sp" class="dir">ExpHojaiSP</a>
            </li>
            <li style="background:#0007ea url(/menuPrincipal/gradient.gif) repeat-x;">
                <a href="/exportar/origen" class="dir">ExpEdoOR</a>
            </li>
            <li style="background:#0007ea url(/menuPrincipal/gradient.gif) repeat-x;">
                <a href="/exportar/netos" class="dir">ExpNetos</a>
            </li>
            <li style="background:#0007ea url(/menuPrincipal/gradient.gif) repeat-x;">
                <a href="/exportar/plantilla" class="dir">Plantilla</a>
            </li>
            <li style="background:#0007ea url(/menuPrincipal/gradient.gif) repeat-x;">
                <a href="/exportar/plantilla-per" class="dir">PlantillaXPer</a>
            </li>
            <li style="background:#0007ea url(/menuPrincipal/gradient.gif) repeat-x;">
                <a href="/exportar/caratula" class="dir">Caratula</a>
            </li>
            <li style="background:#0007ea url(/menuPrincipal/gradient.gif) repeat-x;">
                <a href="/exportar/validacion" class="dir">Valida</a>
            </li>
            <li></li>
        </ul>
    </div>

    <div id="container">
        <div id="intro">
            <h1>&nbsp;</h1>
        </div>
        <div id="content">
            <?= $content ?>
        </div>
    </div>

</div>
</body>
</html>
