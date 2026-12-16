<div class="modal-header">
    <h3 class="modal-title">{!! $title !!}</h3>
</div>
<div class="modal-body">

    <form id="formulario" action="{!! $route !!}" method="post" class="smart-form" novalidate="novalidate">
        {{ csrf_field() }}

        @if($oper == 'edit')
            {{ method_field('PUT') }}
        @endif

        <fieldset>

            <div class="row">

                @include('components.form.text', ['label'=>'Nombre:', 'name'=>'nombre', 'required'=>'true', 'value'=>(isset($item->nombre) && $item->nombre!="")?$item->nombre:""])
                @include('components.form.text', ['label'=>'Apellido:', 'name'=>'apellido', 'required'=>'true', 'value'=>(isset($item->apellido) && $item->apellido!="")?$item->apellido:""])
            </div>
            <div class="row">
                @include('components.form.email', ['label'=>'Correo de acceso:', 'name'=>'email', 'required'=>'true', 'value'=>(isset($item->email) && $item->email!="")?$item->email:""])

                @if($oper == 'edit')
                    @include('components.form.password', ['label'=>'Clave de acceso:', 'name'=>'password', 'required'=>'false', 'value'=>""])
                @else
                    @include('components.form.password', ['label'=>'Clave de acceso:', 'name'=>'password', 'required'=>'true', 'value'=>""])
                @endif


            </div>
            <div class="row">
                @include('components.form.checkbox', [
                    'label' => 'Alertar al iniciar sesión',
                    'name' => 'alerta_login',
                    'checked' => (isset($item->alerta_login) && $item->alerta_login) ? 'true' : 'false',
                    'col' => '12'
                ])
            </div>

        </fieldset>
    </form>

</div>
<div class="modal-footer">
    <button type="button" class="btn btn-danger" data-dismiss="modal">
        <i class="fa fa-times"></i>
        Cerrar
    </button>
    <button type="button" class="btn btn-primary" id="cmdExe">
        <i class="fa fa-save"></i>
        Guardar
    </button>
</div>

<script>
    // Load form valisation dependency

    var pagefunction = function () {


        $("#cmdExe").on('click', function () {
            $("form#formulario").submit();
        });

        // Registration validation script
        $("form#formulario").validate({
            // Rules for form validation
            rules: {},
            // Ajax form submition
            submitHandler: function (form) {

                $(form).ajaxSubmit({
                    success: function () {
                        $("#remoteModal").modal("hide");
                        $.smallBox({
                            title: "Error",
                            content: "<i class='fa fa-clock-o'></i> <i> El registro fue agregado...</i>",
                            color: "#37c441",
                            iconSmall: "fa fa-times fa-2x fadeInRight animated",
                            timeout: 4000
                        });
                        mod.table.ajax.reload();
                    },
                    error: function (data) {

                        $.smallBox({
                            title: "Error",
                            content: "<i class='fa fa-clock-o'></i> <i>" + data.responseJSON.message + "...</i>",
                            color: "#C46A69",
                            iconSmall: "fa fa-times fa-2x fadeInRight animated",
                            timeout: 4000
                        });

                    }
                });

            },
            // Do not change code below
            errorPlacement: function (error, element) {
                error.insertAfter(element.parent());
            }
        });
    };

    // Load form valisation dependency
    loadScript("js/plugin/jquery-form/jquery-form.min.js", pagefunction);


</script>
