<template>
    <div>
        <h1>Map</h1>
        <p>Test de déplacement</p>
    </div>

    <canvas ref="canva" width="1280" height="720">
    </canvas>
</template>

<script setup>

import { ref, onMounted } from 'vue'

const canva = ref(null)   // relié au canvas du template par ref="canva"

const perso = {
    position: { x: 100, y: 100 },
    taille: 32,
}

// 1) le carnet des touches enfoncées (un Set = une liste sans doublons)
const touches = new Set()

// 2) quand on appuie : écrire la touche dans le carnet
function toucheEnfoncee(event) {
    touches.add(event.key)
}

// quand on lâche : la rayer du carnet
function toucheRelachee(event) {
    touches.delete(event.key)
}

function dessiner() {
    // 1. récupérer le pinceau
    const ctx = canva.value.getContext('2d')

    // 2. le fond, sur toute la feuille
    ctx.fillStyle = 'black'
    ctx.fillRect(0, 0, canva.value.width, canva.value.height)

    // 3. le carré, à la position du perso
    ctx.fillStyle = 'white'
    ctx.fillRect(perso.position.x, perso.position.y, perso.taille, perso.taille)
}

function boucle() {

    const vitesse = 3
    // || veut dire "ou"
    if (touches.has('z') || touches.has('ArrowUp')) perso.position.y -= vitesse
    if (touches.has('s') || touches.has('ArrowDown')) perso.position.y += vitesse
    if (touches.has('q') || touches.has('ArrowLeft')) perso.position.x -= vitesse
    if (touches.has('d') || touches.has('ArrowRight')) perso.position.x += vitesse

    // 2) demander au peintre de peindre
    dessiner()

    // 3) redemander le tour suivant
    requestAnimationFrame(boucle)
}


function demarrer() {
    window.addEventListener('keydown', toucheEnfoncee)
    window.addEventListener('keyup', toucheRelachee)
    boucle()
}

onMounted(demarrer)
</script>