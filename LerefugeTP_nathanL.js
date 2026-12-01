const NOMS = ["Dortoir", "Chambre", "Chalet"];
const PRIX_NUITS = [25, 70, 150];
let quantite = 0
let hebergement = 0;
let nuits = 1;
const reservations = [];

let boutonPlus = document.getElementById("plus");
let boutonMoins = document.getElementById("moins");
let affichageQuantite = document.getElementById("nuits");
let affichageTotal = document.getElementById("Total");
let message = document.getElementById("message");

// Modification du titre
document.title = "Réserver vos places";
document.querySelector("h1").textContent = "Réserver vos places";


// Mise à jour de l'affichage
function updateDisplay() {
    affichageQuantite.textContent = nuits;

    let total = nuits * PRIX_NUITS[hebergement];
    if (nuits >= 7) {
        total = total * 0.9;
        message.textContent = "10% de réduction !";
    } else {
        message.textContent = "";
    }
    affichageTotal.textContent = total + " €";
}


// Bouton +
boutonPlus.addEventListener("click", () => {
    if (nuits < 14) {
        nuits++;
        updateDisplay();
    }
      if (nuits >14) {
        nuits--;
        message.textContent = "";
        updateDisplay();
    } else {
        alert("Maximum atteint : 14 nuits");
    }
});

// Bouton -
boutonMoins.addEventListener("click", () => {
    if (nuits > 0) {
        nuits--;
        message.textContent = "";
        updateDisplay();
    } else {
        message.textContent = "La quantité ne peut pas être négative.";
    }
});

// Affichage de l'hébergement
function afficherHebergement(index) {
    if (index < 0 || index >= NOMS.length) {
        console.error("Index hors limites");
        return;
    }

    hebergement = index;

    document.getElementById("hebergement").textContent = NOMS[index];
    document.getElementById("prix-nuit").textContent = PRIX_NUITS[index];

    updateDisplay();
}

// Association des boutons
document.getElementById("dortoir").addEventListener("click", () => afficherHebergement(0));
document.getElementById("chambre").addEventListener("click", () => afficherHebergement(1));
document.getElementById("chalet").addEventListener("click", () => afficherHebergement(2));

// Affichage initial
afficherHebergement(0);
