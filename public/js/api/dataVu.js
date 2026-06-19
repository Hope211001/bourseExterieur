import { api } from "./api.js";
import { tableau } from "./tableau.js";



api.universitaire().then(response => {
    const search = document.getElementById("search-input");
    const verified = document.getElementById("search-verified");
    const table = document.getElementById("table-verification")
    const body = document.getElementById('body');
    const NotVerified = document.getElementById("search-not-verified");
    const refresh = document.getElementById("refresh-table");
    const searchC = document.getElementById("rechercheC");


    let datas = response.data

    //Copie de la données
    let originalData = datas.slice()

    const deleteTable = function () {
        // Supprimer le contenu HTML du tableau
        body.innerHTML = "";

    }

    //Parcourir les données
    const setData = function (datas) {
        datas.forEach(data => {
            //Affiche le tableau dans bachelier
            tableau.universitaire(data)
        });
    }

    //Afficher toutes les donnée
    setData(datas)
    return;


    search.addEventListener("input", function (e) {
        //Supprimer les contenu de la table 
        deleteTable()

        // Récupérer la valeur de l'input
        const value = search.value;

        if (value === null || value === "") {
            setData(datas);
            return;
        }

        // Réinitialiser les données filtrées à la copie des données originales
        originalData = datas.slice();

        // Filtrer à partir de la valeur de l'input
        let filteredData = originalData.filter(function (data) {
            return data.candidat.NOM.includes(value)
                || data.id.toString().includes(value);
        });

        //Pivot 
        // let filteredData = originalData.filter(function(data) {
        //     return data.pays.some(function(donne){
        //         return donne.SPECIALITE.includes(value)
        //     }
        // )})


        // originalData.forEach(function(data) {
        //     console.log(data.candidat.NOM);
        // })


        // filteredData.forEach(data => {
        //     //Affiche le tableau dans bachelier
        //     tableau.bachelier(data)
        // });



        // Afficher les résultats filtrés
        setData(filteredData);
    })

    //AFFICHER LES VERIFIER
    verified.addEventListener('click', function () {
        deleteTable()
        datas = originalData.filter(function (data) {
            return data.VERIFICATION === true
        })

        setData(datas)

    })

    //AFFICHER LES non VERIFIER
    NotVerified.addEventListener('click', function () {
        deleteTable()
        datas = originalData.filter(function (data) {
            return !data.VERIFICATION
        })

        setData(datas)

    })

    //Actualiser
    refresh.addEventListener('click', function () {
        deleteTable()
        setData(originalData)
    })

    searchC.addEventListener("submit", function (e) {
        e.preventDefault();
        deleteTable();
        const MG = document.getElementById("MG").value;
        const region = document.getElementById("region").value;
        const serie = document.getElementById("serie").value;
        const mention = document.getElementById("mention").value;
        const sexe = document.getElementById("sexe").value;
        const etatSelect = document.getElementById("etat");
        const etat = etatSelect.value;
        const searchDate = document.getElementById("searchDate").value; // Date de recherche
    
        let filteredData = originalData.filter(function (data) {
            const createdAt = new Date(data.created_at);
            const isDateMatch = searchDate === "" || createdAt.toDateString() === new Date(searchDate).toDateString();
    
            // Vérifier si les autres champs correspondent aux critères de recherche
            const isRegionMatch = region === "" || data.candidat.region.REGION === region;
            const isSerieMatch = serie === "" || data.candidat.BACC_SERIE === serie;
            const isMentionMatch = mention === "" || data.candidat.BACC_MENTION === mention;
            const isEtatMatch = etat === "" || data.VERIFICATION === (etat === "true");
            const isSexeMatch = sexe === "" || data.candidat.SEXE === sexe;
            const isMGMatch = MG === "" || data.candidat.bachelier.MG === MG;
    
            return isDateMatch && isRegionMatch && isSerieMatch && isMentionMatch && isEtatMatch && isSexeMatch && isMGMatch;
        });
    
        setData(filteredData);
    });


    
    


   
}).catch(err => {
    console.log(err);
});


//Supprimer les contenue du tableau






