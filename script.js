// script.js

// Animar el formulario al cargar la página
gsap.from(".wrapper", {
    duration: 1,
    opacity: 0,
    y: -50,
    ease: "power2.out"
});


// Animación de pulsación en botones
const buttons = document.querySelectorAll("button");

buttons.forEach(button => {
    button.addEventListener("mouseenter", () => {
        gsap.to(button, { scale: 1.05, duration: 0.2, ease: "power1.out" });
    });

    button.addEventListener("mouseleave", () => {
        gsap.to(button, { scale: 1, duration: 0.2, ease: "power1.out" });
    });
});

// Bounce en los inputs al hacer focus
const inputs = document.querySelectorAll(".input-field input");

inputs.forEach(input => {
    input.addEventListener("focus", () => {
        gsap.fromTo(input, 
            { scale: 1 },
            { scale: 1.05, duration: 0.3, ease: "bounce.out" }
        );
    });

    input.addEventListener("blur", () => {
        gsap.to(input, { scale: 1, duration: 0.3, ease: "power1.out" });
    });
});

