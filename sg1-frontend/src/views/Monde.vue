<template>
    <div>
        <h1>{{ planete ? planete.nom : 'Chargement…' }}</h1>
        <p>{{ erreur }}</p>
    </div>

    <canvas ref="canva" width="1280" height="720">
    </canvas>
</template>

<script setup>

import { ref, onMounted, onUnmounted } from 'vue'

const canva = ref(null)   // relié au canvas du template par ref="canva"
const URL_PLANETE = '/api/planetes/1'
const perso = {
    position: { x: 100, y: 100 },
    taille: 32,
}

const planete = ref(null)   // vide tant que pas chargée
const erreur = ref('')      // message si ça rate

async function chargerPlanete() {
    try {
        const reponse = await fetch(URL_PLANETE)
        if (!reponse.ok) throw new Error('code ' + reponse.status)
        planete.value = await reponse.json()
    } catch (e) {

        console.error(e)
        erreur.value = 'Impossible de charger la planète'
    }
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

let idBoucle = 0   // le numéro du prochain tour prévu
let dernierTemps = 0   // l'heure du tour précédent

function boucle(temps) {
    // secondes écoulées depuis le tour précédent (/1000 car ms → s)
    const dt = (temps - dernierTemps) / 1000
    // on retient l'heure de ce tour pour le tour suivant
    dernierTemps = temps


    const vitesse = 200 // maintenant en pixels PAR SECONDE
    // || veut dire "ou"
    if (touches.has('z') || touches.has('ArrowUp')) perso.position.y -= vitesse * dt
    if (touches.has('s') || touches.has('ArrowDown')) perso.position.y += vitesse * dt
    if (touches.has('q') || touches.has('ArrowLeft')) perso.position.x -= vitesse * dt
    if (touches.has('d') || touches.has('ArrowRight')) perso.position.x += vitesse * dt
    // empêcher de sortir de l'écran
    const largeur = canva.value.width
    const hauteur = canva.value.height

    if (perso.position.x < 0) perso.position.x = 0
    if (perso.position.y < 0) perso.position.y = 0
    if (perso.position.x > largeur - perso.taille) perso.position.x = largeur - perso.taille
    if (perso.position.y > hauteur - perso.taille) perso.position.y = hauteur - perso.taille
    // 2) demander au peintre de peindre
    dessiner()

    // 3) redemander le tour suivant
    idBoucle = requestAnimationFrame(boucle)
}



function demarrer() {
    window.addEventListener('keydown', toucheEnfoncee)
    window.addEventListener('keyup', toucheRelachee)
    dernierTemps = performance.now()   // l'heure de départ
    idBoucle = requestAnimationFrame(boucle)
    // '/mock/planete.json' si l'API est arrêtée

    chargerPlanete()
}

onMounted(demarrer)

function arreter() {
    window.removeEventListener('keydown', toucheEnfoncee)
    window.removeEventListener('keyup', toucheRelachee)
    cancelAnimationFrame(idBoucle)
}

onUnmounted(arreter)
</script>