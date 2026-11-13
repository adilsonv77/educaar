@extends('layouts.app')

@section('content')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const inputNome = document.getElementById("nome");
            const inputModelo = document.getElementById("glb");

            const submit = document.getElementById("submitModelo")

            submit.addEventListener('click', async () => {
                console.log("ronaldo");

                const nome = inputNome.value;
                const arquivo = inputModelo.files[0];
                const activityId = @json($id);

                const dados = new FormData();
                dados.append('nome', nome)
                dados.append('glb', arquivo);
                dados.append('activity_id', activityId);

                inputNome.disabled = true;
                inputModelo.disabled = true;

                const resposta = await fetch(
                    @json(route('modelo3d.store')),
                    {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': @json(csrf_token()),
                            'Accept': 'application/json'
                        },
                        body: dados
                    }
                );
            });
        });
    </script>

    <div class="conteudo">
        <label for="alterarNome">{{ __('Name') }}</label>
        <input type="text" id="nome"/>

        <label for="alterar3D">{{ __('3D Model') }} (GLB ou GLTF->ZIP)*</label>
        <span class="alert-danger">{{ __('Max size: :size', ['size' => '30MB']) }}</span>
        <input type="file" style="border:none" class="form-control" name="glb"
               id="glb" accept=".glb, .zip" onchange="upload_check()"/>
        <input type="button" id="submitModelo" value="{{__('Save')}}">

        <div id="modelos">
            @foreach($modelos as $item)
                <a>{{$item->name}}</a>
            @endforeach
        </div>
    </div>
@endsection
