function confirmDelete(id, nom) {
    return confirm('Voulez-vous vraiment supprimer l\'etudiant "' + nom + '" ?');
}

document.addEventListener('DOMContentLoaded', function() {
    
    const formAjout = document.getElementById('etudiantForm');
    if (formAjout) {
        formAjout.addEventListener('submit', function(e) {
            if (!validateForm(this)) {
                e.preventDefault();
            }
        });
    }
    
    const formUpdate = document.getElementById('updateForm');
    if (formUpdate) {
        formUpdate.addEventListener('submit', function(e) {
            if (!validateForm(this)) {
                e.preventDefault();
            }
        });
    }
    
    const searchInput = document.getElementById('searchInput');
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            filterTable();
        });
    }
    
    const filterFiliere = document.getElementById('filterFiliere');
    if (filterFiliere) {
        filterFiliere.addEventListener('change', function() {
            filterTable();
        });
    }
});

function validateForm(form) {
    const nom = form.querySelector('[name="nom"]');
    const prenom = form.querySelector('[name="prenom"]');
    const filiere_id = form.querySelector('[name="filiere_id"]');
    
    let isValid = true;
    
    if (nom && nom.value.trim() === '') {
        alert('Le nom est obligatoire');
        isValid = false;
    }
    
    if (prenom && prenom.value.trim() === '') {
        alert('Le prenom est obligatoire');
        isValid = false;
    }
    
    if (filiere_id && filiere_id.value === '') {
        alert('Veuillez selectionner une filiere');
        isValid = false;
    }
    
    return isValid;
}

function filterTable() {
    const searchTerm = document.getElementById('searchInput').value.toLowerCase();
    const filterFiliere = document.getElementById('filterFiliere').value;
    const table = document.getElementById('etudiantsTable');
    const tbody = table.querySelector('tbody');
    const rows = tbody.querySelectorAll('tr');
    
    rows.forEach(function(row) {
        if (row.classList.contains('empty-row')) {
            return;
        }
        
        const cells = row.querySelectorAll('td');
        const nom = cells[1].textContent.toLowerCase();
        const prenom = cells[2].textContent.toLowerCase();
        const filiere = cells[3].textContent.toLowerCase();
        const rowFiliereId = row.getAttribute('data-filiere');
        
        const matchesSearch = searchTerm === '' || 
            nom.includes(searchTerm) || 
            prenom.includes(searchTerm) || 
            filiere.includes(searchTerm);
        
        const matchesFiliere = filterFiliere === '' || 
            rowFiliereId === filterFiliere;
        
        if (matchesSearch && matchesFiliere) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
}