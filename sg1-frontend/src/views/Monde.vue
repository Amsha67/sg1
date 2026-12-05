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
    // 1) bouger le carré : ajouter 1 à sa position x
    perso.position.x += 1

    // 2) demander au peintre de peindre
    dessiner()

    // 3) redemander le tour suivant
    requestAnimationFrame(boucle)
}


onMounted(boucle)
</script>