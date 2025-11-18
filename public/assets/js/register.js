document.addEventListener('DOMContentLoaded', function() {
    // Sélectionnez le champ d'âge et l'élément de message d'erreur
    const ageInput = document.getElementById('ageInput');
    const ageError = document.getElementById('ageError');

    // Fonction pour afficher le message d'erreur
    function showError(message) {
        ageError.textContent = message;
        ageError.style.display = 'block';
    }

    // Fonction pour effacer le message d'erreur
    function clearError() {
        ageError.textContent = '';
        ageError.style.display = 'none';
    }

    // Écoutez l'événement d'entrée dans le champ d'âge
    ageInput.addEventListener('input', function() {
        const age = parseInt(ageInput.value);
        if (isNaN(age) || age < 18) {
            showError('L\'âge doit être d\'au moins 18 ans.');
        } else {
            clearError();
        }
    });

    // Define options map
    const optionsMap = {
        'Toxicity': ['',
               'Myocardial toxicity of anthracyclines',
               'Hormone therapy in oncology', 
               'Targeted therapies ',
               'Cardiovascular toxicity ',
               'Prostate cancer',
               'Chest pain under 5-FU',
               'Cancer immunotherapies',
               'Breast cancer & hormone therapys',
               'ACS and cancer',
            ],
        'Cardiac complications': ['',
               'Valvulopathies', 
               'Heart and diabetes', 
               'All about defibrillation I',
               'Cardiovascular surgery',
               'Echocardiography: tips and tricks?',
               'Troponins',
               'Cardiovascular management',
               'All about defibrillation II',
               'Heart failure',
            ],
        'Vasculo-Oncology': ['',
               'Cardio oncology', 
               'Echocardiography',
               'Cardiac MRI',
               'the Coronary Bifurcation',
               'Acute coronary syndrome (ACS)',
               ' Coronary perforation',
               'Coronary thrombosis on Mega Coronary',
               'Amyloidosis cardiac MRI',
               'Amyloidosis cardiac MRI',
        ] // Modify options as per your requirement
    };

    // Function to update axe select options based on selected thematic
    function updateAxeOptions(selectedTheme) {
        const axeSelect = document.getElementById('axeSelect2'); // Modifier ici en 'axeSelect2'
        const options = optionsMap[selectedTheme];
        axeSelect.innerHTML = '';
        if (options) {
            options.forEach(option => {
                const optionElement = document.createElement('option');
                optionElement.value = option;
                optionElement.textContent = option;
                axeSelect.appendChild(optionElement);
            });
        }
    }

    // Function to update axe select options in signin page based on selected thematic
    function updateAxeOptionsSignin(selectedTheme) {
        const axeSelectSignin = document.getElementById('axeSelectSignin'); // Utilisez l'identifiant unique
        const options = optionsMap[selectedTheme];
        axeSelectSignin.innerHTML = '';
        if (options) {
            options.forEach(option => {
                const optionElement = document.createElement('option');
                optionElement.value = option;
                optionElement.textContent = option;
                axeSelectSignin.appendChild(optionElement);
            });
        }
    }

    // Event listener for thematic select change in signin page
    const thematicSelectSignin = document.getElementById('thematicSelect');
    thematicSelectSignin.addEventListener('change', function() {
        const selectedTheme = this.value;
        updateAxeOptionsSignin(selectedTheme);
    });

    

    // Function to handle thematic select change event
    function thematicSelectChangeHandler() {
        const selectedTheme = this.value;
        updateAxeOptions(selectedTheme);
    }

    // Event listener for thematic select change
    const thematicSelect = document.getElementById('thematicSelect');
    thematicSelect.addEventListener('change', thematicSelectChangeHandler);

    // Event listener for thematic select change in signup page
const thematicSelectSignup = document.getElementById('thematicSelectSignup');
thematicSelectSignup.addEventListener('change', function() {
    const selectedTheme = this.value;
    updateAxeOptionsSignup(selectedTheme);
});

// Function to update axe select options in signup page based on selected thematic
function updateAxeOptionsSignup(selectedTheme) {
    const axeSelectSignup = document.getElementById('axeSelectSignup'); // Identifiant unique
    const options = optionsMap[selectedTheme];
    axeSelectSignup.innerHTML = '';
    if (options) {
        options.forEach(option => {
            const optionElement = document.createElement('option');
            optionElement.value = option;
            optionElement.textContent = option;
            axeSelectSignup.appendChild(optionElement);
        });
    }
}



    // Fonction pour valider l'adresse e-mail
    function validateEmail(email) {
        // Utilisez une expression régulière pour vérifier si l'adresse e-mail se termine par "@gmail.com"
        return /@gmail\.com$/.test(email);
    }

    // Fonction pour afficher le message d'erreur pour l'e-mail
    function showEmailError() {
        const emailInput = document.getElementsByName('emain')[0]; // Sélectionnez le champ d'e-mail
        emailInput.classList.add('error'); // Ajoutez une classe d'erreur pour appliquer un style CSS
    }

    // Fonction pour effacer le message d'erreur pour l'e-mail
    function clearEmailError() {
        const emailInput = document.getElementsByName('emain')[0]; // Sélectionnez le champ d'e-mail
        emailInput.classList.remove('error'); // Retirez la classe d'erreur
    }

    // Écoutez l'événement de soumission du formulaire
    const submitButton = document.querySelector('.submit');
    submitButton.addEventListener('click', function(event) {
        const email = document.getElementsByName('emain')[0].value; // Récupérez la valeur de l'e-mail
        if (!validateEmail(email)) { // Vérifiez si l'e-mail est valide
            showEmailError(); // Affichez le message d'erreur si l'e-mail n'est pas valide
            event.preventDefault(); // Empêchez la soumission du formulaire
        } else {
            clearEmailError(); // Effacez le message d'erreur s'il y en a un
        }
    });

    document.getElementById('visitorForm').addEventListener('submit', function(event) {
        // Empêcher le comportement de soumission par défaut du formulaire
        event.preventDefault();
        
        // Envoyer le formulaire via JavaScript
        this.submit();
        
        // Rediriger l'utilisateur vers la page success.blade.php
        window.location.href = '/success';
    });
    
    document.getElementById('participantForm').addEventListener('submit', function(event) {
        // Empêcher le comportement de soumission par défaut du formulaire
        event.preventDefault();
        
        // Envoyer le formulaire via JavaScript
        this.submit();
        
        // Rediriger l'utilisateur vers la page success.blade.php
        window.location.href = '/success';
    });



    
    

});