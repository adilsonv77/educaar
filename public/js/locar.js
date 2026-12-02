import {App} from 'locar';
import * as THREE from 'three';



export async function initAR(canvas){
    const app= new App({
        cameraOptions: {hFov: 90, near: 0.001, far: 0.001},
        canvas: canvas
    });

    try {
        const locar = await app.start();
    } catch (e) {

    }
}
