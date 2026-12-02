@extends('layouts.mobile')

@section('style')

@endsection

@section('content')
<script type="importmap">
    {
      "imports": {
        "three": "https://unpkg.com/three@0.160.0/build/three.module.js",
        "locar": "https://unpkg.com/locar@0.2.12/dist/locar.es.js"     }
    }
</script>
<script type="module">
    const canvas = document.querySelector("#AR");

    import {initAR} from '/js/locar.js';
    await initAR(canvas);
</script>
<canvas id="AR"></canvas>
@endsection
