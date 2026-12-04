const actions = { // Skapar objektet som heter actions.
    'submit-form'(element) { // Elementet som skickas med från lyssnaren
        const statusTarget = document.querySelector('[data-js-target="form-message"]'); //hittar HTML-elementet med attribut data-js-target="form-message"
        //Här kan man lägga till ytterligare funktion, just nu hittas bara elementet men inget mer görs.
    },

    'print-resume'() { //här sker en tydligare funktion än för "submit-form eftersom vi även ändrar textinnehållet"
        const confirmationTarget = document.querySelector('[data-js-target="resume-confirmation"]'); // Letar efter attributet data-js-target="resume-confirmation"
        if (confirmationTarget) { // Kontrollerar att HTML-elementet finns
            confirmationTarget.textContent = "CV redo för utskrift"; // Visar bekräftelsemeddelandet
        }
    }
};

// Lägger till en lyssnare för klick
document.addEventListener('click', (event) => {
    const trigger = event.target.closest('[data-js-action]'); // Letar uppåt efter ett element med data-js-action
    if (!trigger || trigger.tagName === 'FORM') return; // Avslutar om inget element hittas eller om det är ett formulär
    const actionName = trigger.dataset.jsAction; // Hämtar värdet från elementets data-js-action, exempelvis "print-resume"
    if (typeof actions[actionName] === 'function') { // Kontrollerar att funktionen finns innan den körs
        actions[actionName](trigger); // Kör funktionen
    }
});

// Lägger till en lyssnare för formuläret
document.addEventListener('submit', (event) => {
    const form = event.target.closest('form[data-js-action]'); // Letar efter ett formulär med data-js-action
    if (!form) return; // Om formuläret inte hittas avslutas processen
    const actionName = form.dataset.jsAction; // Hämtar värdet från formulärets data-js-action, exempelvis "submit-form"
    if (typeof actions[actionName] === 'function') { // Kontrollerar att funktionen finns innan den körs
        actions[actionName](form); // Kör funktionen
    }
});