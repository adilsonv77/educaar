@extends('layouts.mobile')

@section('style')
<style>
    /* Container principal */
    .content-container {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 30px;
        padding: 20px;
    }

    /* Seções AR e Mapa */
    #ar, #mapa {
        flex: 1;
        padding: 25px;
        background-color: #f5f5f5;
        border-radius: 10px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    }

    /* Títulos */
    #ar h1, #mapa h1 {
        font-size: 24px;
        margin-bottom: 20px;
        color: #333;
    }

    /* Links */
    #ar a, #mapa a {
        display: inline-block;
        padding: 10px 15px;
        margin: 5px 0;
        background-color: #007bff;
        color: white;
        text-decoration: none;
        border-radius: 6px;
        transition: background-color 0.3s;
    }

    #ar a:hover, #mapa a:hover {
        background-color: #0056b3;
    }

    /* Responsividade */
    @media (max-width: 768px) {
        .content-container {
            flex-direction: column;
        }

        #ar, #mapa {
            width: 100%;
            box-sizing: border-box;
        }
    }
</style>
@endsection

@section('content')
    @if ($temAR)
        <div id="ar">
            <h1>Realidade Aumentada</h1>
            <a href="https://i.scdn.co/image/ab67616d00001e02ac6c0ae0b9a524f6ecb1d332">AR</a>
        </div>
    @endif

    @if ($temMapa)
        <div id="mapa">
            <h1>Caça ao Tesouro</h1>
            @foreach($activities as $activity)
                @if ($activity->tipo === "Mapa")
                    <a href="{{route('student.showLocar',['activity' => $activity->id])}}">{{$activity->name}}</a>
                @endif
            @endforeach
        </div>
    @endif
@endsection

