<div id="app-loading" hidden role="status" aria-live="polite">
    <div class="app-loading-track"></div>
    <span class="app-loading-label">Cargando...</span>
</div>

<div class="app-feedback" aria-live="polite">

    <?php
        $avisos = [
            'exito' => 'success',
            'error' => 'error',
            'status' => 'success',
        ];
    ?>

    <?php foreach ($avisos as $clave => $tipo): ?>

        <?php if (is_string(session($clave)) && session($clave) !== ''): ?>

            <div class="app-toast app-toast-<?= e($tipo) ?>"
                 role="<?= $tipo === 'error' ? 'alert' : 'status' ?>">

                <span><?= e(session($clave)) ?></span>

                <button type="button"
                        data-toast-close
                        aria-label="Cerrar aviso">
                    &times;
                </button>

            </div>

        <?php endif; ?>

    <?php endforeach; ?>

    <?php if (isset($errors) && $errors->any()): ?>

        <div class="app-toast app-toast-error" role="alert">

            <span>
                Revisa los datos del formulario. Hay campos que requieren atención.
            </span>

            <button type="button"
                    data-toast-close
                    aria-label="Cerrar aviso">
                &times;
            </button>

        </div>

    <?php endif; ?>

</div>