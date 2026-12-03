const header = document.querySelector(".site-header");

function majHeader() {
  // offsetHeight = hauteur du header en pixels (recalculée à chaque fois,
  // car elle change sur mobile où le header est plus haut).
  const seuil = header.offsetHeight; //Mettre direct en blur sur les autres pages que la page d'accueil.

  // window.scrollY = nombre de pixels défilés depuis le haut de la page.
  // Au-delà de la hauteur du header, il aurait complètement disparu :
  // on ajoute la classe "transparent". Sinon, on la retire.
  header.classList.toggle("transparent", window.scrollY > seuil);
}

// On vérifie à chaque défilement ({ passive: true } garde le scroll fluide).
window.addEventListener("scroll", majHeader, { passive: true });

// On revérifie si la fenêtre est redimensionnée (la hauteur du header peut changer).
window.addEventListener("resize", majHeader);

// On l'exécute une fois au chargement, au cas où la page s'ouvre déjà scrollée.
majHeader();
