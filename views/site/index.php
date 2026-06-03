<?php

use yii\helpers\Url;

$this->title = 'One Piece Movie Site';
?>

<div class="container mt-4">

    <!-- BANNER -->
    <div class="mb-5 rounded overflow-hidden shadow-lg"
         style="
            background:
            linear-gradient(
                rgba(0,0,0,.65),
                rgba(0,0,0,.65)
            ),
            url('https://images.alphacoders.com/606/606263.jpg');

            background-size:cover;
            background-position:center;
            min-height:320px;
         ">

        <div class="d-flex flex-column justify-content-center align-items-center text-center text-white"
             style="min-height:320px;">

            <h1 class="display-3 fw-bold">
                One Piece Movie Site
            </h1>

            <p class="lead">
                Sistema de Gestión de Películas
            </p>

            <?php if (!Yii::$app->user->isGuest): ?>
                <div class="mt-3">
                    <h4>
                        Bienvenido, <?= Yii::$app->user->identity->username ?>
                    </h4>
                </div>
            <?php endif; ?>

        </div>

    </div>

    <!-- ESTADÍSTICAS -->
    <div class="row mb-5">

        <div class="col-md-3 mb-3">
            <div class="card shadow text-center h-100 border-0">
                <div class="card-body">
                    <h2 class="fw-bold text-danger">
                        <?= \app\models\Pelicula::find()->count() ?>
                    </h2>
                    <h5>Películas</h5>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card shadow text-center h-100 border-0">
                <div class="card-body">
                    <h2 class="fw-bold text-danger">
                        <?= \app\models\Actor::find()->count() ?>
                    </h2>
                    <h5>Actores</h5>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card shadow text-center h-100 border-0">
                <div class="card-body">
                    <h2 class="fw-bold text-danger">
                        <?= \app\models\Director::find()->count() ?>
                    </h2>
                    <h5>Directores</h5>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card shadow text-center h-100 border-0">
                <div class="card-body">
                    <h2 class="fw-bold text-danger">
                        <?= \app\models\Genero::find()->count() ?>
                    </h2>
                    <h5>Géneros</h5>
                </div>
            </div>
        </div>

    </div>

    <!-- MÓDULOS -->
    <div class="row">

        <div class="col-md-3 mb-4">
            <div class="card shadow h-100 border-0">
                <div class="card-body text-center">

                    <h4 class="fw-bold">Películas</h4>

                    <p>
                        Gestiona todas las películas registradas.
                    </p>

                    <a href="<?= Url::to(['pelicula/index']) ?>"
                       class="btn btn-danger">

                        Gestionar

                    </a>

                </div>
            </div>
        </div>

        <div class="col-md-3 mb-4">
            <div class="card shadow h-100 border-0">
                <div class="card-body text-center">

                    <h4 class="fw-bold">Actores</h4>

                    <p>
                        Consulta y administra los actores.
                    </p>

                    <a href="<?= Url::to(['actor/index']) ?>"
                       class="btn btn-danger">

                        Gestionar

                    </a>

                </div>
            </div>
        </div>

        <div class="col-md-3 mb-4">
            <div class="card shadow h-100 border-0">
                <div class="card-body text-center">

                    <h4 class="fw-bold">Directores</h4>

                    <p>
                        Administra los directores registrados.
                    </p>

                    <a href="<?= Url::to(['director/index']) ?>"
                       class="btn btn-danger">

                        Gestionar

                    </a>

                </div>
            </div>
        </div>

        <div class="col-md-3 mb-4">
            <div class="card shadow h-100 border-0">
                <div class="card-body text-center">

                    <h4 class="fw-bold">Géneros</h4>

                    <p>
                        Organiza las categorías de películas.
                    </p>

                    <a href="<?= Url::to(['genero/index']) ?>"
                       class="btn btn-danger">

                        Gestionar

                    </a>

                </div>
            </div>
        </div>

    </div>

</div>