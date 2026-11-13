@extends('layouts.app')

@section('style')
    <style>


        /* =========================================
           CONTEÚDO PRINCIPAL
        ========================================= */
        .conteudo {
            display: flex;
            align-items: stretch;
            gap: 20px;
            padding: 16px;
            width: 100%;
            box-sizing: border-box;
        }

        /* =========================================
           PAINEL DE QUESTÕES
        ========================================= */
        #questoes {
            flex: 0 0 340px;
            width: 340px;
            min-width: 280px;
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        /* =========================================
           BOTÃO DE MODELOS 3D
        ========================================= */
        #btn-modelos {
            display: flex !important;
            align-items: center;
            justify-content: center;
            width: 100%;
            min-height: 42px;
            padding: 10px 16px;
            margin-bottom: 5px;

            background-color: var(--primary);
            color: #fff !important;

            border: 1px solid var(--primary);
            border-radius: 5px;

            font-size: 14px;
            font-weight: 600;
            text-align: center;
            text-decoration: none !important;

            transition: opacity 0.2s ease, transform 0.2s ease;
        }

        #btn-modelos:hover {
            opacity: 0.9;
            color: #fff !important;
            text-decoration: none !important;
            transform: translateY(-1px);
        }

        /* =========================================
           CARDS DAS QUESTÕES
        ========================================= */
        #questoes .questao-item {
            display: flex;
            flex-direction: column;
            gap: 12px;

            padding: 15px;
            border: 1px solid #dee2e6;
            border-radius: 6px;
            background-color: #fff;

            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
        }

        /* Texto da questão */
        #questoes .questao-item label {
            display: block;
            margin: 0;

            font-weight: 600;
            font-size: 14px;
            line-height: 1.5;
        }

        /* =========================================
           SELECTS
        ========================================= */
        #questoes .questao-item select {
            display: block;
            width: 100%;
            max-width: 100%;
            min-height: 38px;
            padding: 6px 10px;

            box-sizing: border-box;
            border: 1px solid #ced4da;
            border-radius: 4px;

            background-color: #fff;
            font-size: 14px;
        }

        /* =========================================
           BOTÃO MAPEAR
        ========================================= */
        #questoes .questao-item button {
            width: 100%;
            min-height: 38px;
            padding: 8px 12px;

            border: none;
            border-radius: 4px;

            background-color: var(--primary);
            color: #fff;

            font-size: 14px;
            font-weight: 600;

            cursor: pointer;
            transition: opacity 0.2s ease;
        }

        #questoes .questao-item button:hover {
            opacity: 0.85;
        }

        /* =========================================
           MAPA
        ========================================= */
        #mapa {
            flex: 1;
            min-width: 0;
            width: 100%;
            height: calc(100vh - 100px);

            border-radius: 5px;
            overflow: hidden;
            border: 1px solid #dee2e6;
        }

        /* =========================================
           RESPONSIVIDADE
        ========================================= */
        @media (max-width: 900px) {
            .conteudo {
                flex-direction: column;
            }

            #questoes {
                flex: none;
                width: 100%;
                min-width: 0;
            }

            #mapa {
                width: 100%;
                height: 70vh;
                min-height: 400px;
            }
        }

        @media (max-width: 576px) {
            .conteudo {
                padding: 10px;
                gap: 15px;
            }

            #mapa {
                height: 70vh;
                min-height: 350px;
            }

            #btn-modelos {
                min-height: 40px;
            }
        }

        /* BOTÃO SALVAR */
        #btnSalvar {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            min-height: 38px;
            padding: 8px 12px;
            margin-top: 5px;

            border: none;
            border-radius: 4px;

            background-color: var(--primary);
            color: #fff;

            font-size: 14px;
            font-weight: 600;

            cursor: pointer;
            transition: opacity 0.2s ease;
        }

        #btnSalvar:hover {
            opacity: 0.85;
        }


    </style>
@endsection

@section('content')
    <script src="https://cdn.jsdelivr.net/npm/ol@v10.11.0/dist/ol.js"></script>
    <script>
        //#region ordenação
        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('.seletorOrdem').forEach(select => {
                select.addEventListener('mouseenter', () => {
                    select.dataset.prevValue = select.value
                });
                select.addEventListener('change',() => {
                    document.querySelectorAll('.seletorOrdem').forEach(select2 => {
                        if (select2.value === select.value && select !== select2)
                        {
                            select2.value = select.dataset.prevValue;
                            console.log('ronaldo');
                        }
                    });
                });
            });
        });
        //#endregion
        //#region mapa
        let mappingQuestion = null;
        let mapping = false;

        function mapear(id) {
            console.log('mapeando paizao');
            mapping = true;
            mappingQuestion = id;
        }

        document.addEventListener("DOMContentLoaded",() => {

            let mapa = new ol.Map({
                target: 'mapa',
                layers: [
                    new ol.layer.Tile({
                        source: new ol.source.OSM()
                    })
                ],
                view: new ol.View({
                    center: ol.proj.fromLonLat([-49.537015,-27.049086]),
                    zoom:18
                })
            });

            mapa.on('click', async function(event) {
                if (!mapping) return;

                const [lon,lat] = ol.proj.toLonLat(event.coordinate);

                const resposta = await fetch('/questions/' + mappingQuestion,
                    {
                        method: 'PATCH',
                        headers: {
                            'X-CSRF-TOKEN': @json(csrf_token()),
                            'Accept': 'application/json',
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify({
                            lat: lat,
                            lon: lon
                        })
                    }
                );
                //window.location.reload();

                console.log('mapeado truta');

                mapping = false;
                mappingQuestion = null;
            })
        });
        //#endregion
        //#region salvar
        async function salvar(){
            const questoes = document.querySelectorAll('.questao-item');

            for (const item of questoes){
                const idQuestao = item.dataset.idQuestao;
                const modeloSelecionado = item.querySelector('.seletorModelo').value;
                const ordemSelecionada = item.querySelector('.seletorOrdem').value;

                const resposta = await fetch('/questions/' + idQuestao,
                    {
                        method: 'PATCH',
                        headers: {
                            'X-CSRF-TOKEN': @json(csrf_token()),
                            'Accept': 'application/json',
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify({
                            modelo_3d_id: modeloSelecionado,
                            order_position: ordemSelecionada
                        })
                    }
                );
            }

            console.log('salvado truta')
        }
        //#endregion
    </script>
    <div class="conteudo">


        <div id="questoes">
            <a id="btn-modelos" href="/modelo3d/{{ $id }}" title="novo">{{__('3D Models')}}</a>

            @foreach($questions as $item)
                <div class="questao-item" data-id-questao="{{$item->id}}">
                    <label for="questao">{{$item->question}}</label>
                    <select class="seletorModelo">
                        @foreach($modelos as $modelo)
                            <option value="{{$modelo->id}}" @if($modelo->id == $item->modelo_3d_id) selected @endif>{{$modelo->name}}</option>
                        @endforeach
                    </select>
                    <select class="seletorOrdem" data-prevValue="">
                        @for($i = 1; $i <= $questions->count(); $i ++)
                            <option @if($i == $item->order_position) selected @endif value="{{$i}}">{{$i}}</option>
                        @endfor
                    </select>
                    <button class="btnMapear" onClick="mapear({{$item->id}});">Mapear</button>
                </div>
            @endforeach

            <button id="btnSalvar" onClick="salvar();">Salvar</button>
        </div>

        <div id="mapa"></div>
    </div>
@endsection
