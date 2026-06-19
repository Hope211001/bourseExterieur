class tableaux {
    bachelier(data) {
        const body = document.getElementById('body');
        const row = document.createElement('tr');

        // Formater la date
        const dateObj = new Date(data.created_at);
        const formattedDate = `${dateObj.getDate()}/${dateObj.getMonth() + 1}/${dateObj.getFullYear()}`;

        row.innerHTML = `
            <tr>
                <td>${data.id}</td>
                <td>${formattedDate}</td>
                <td>${data.candidat.NOM} ${data.candidat.PRENOM}</td>
                <td>${data.candidat.SEXE}</td>
                <td>${data.candidat.region.REGION}</td>
                <td>${data.candidat.BACC_SERIE}</td>
                <td>${data.candidat.BACC_MENTION}</td>
                <td>${data.candidat.BACC_ANNEE}</td>
                <td>${data.candidat.bachelier.MG}</td>
                <td>
                    ${data.VERIFICATION
                        ? `<span class="badge bg-success"><i class="fas fa-check"></i> oui</span>`
                        : `<span class="badge bg-danger"><i class="far fa-times-circle"></i> non</span>`}
                </td> 
                <td>
                    <div class="d-flex flex-wrap gap-3">
                        <a href="${'/Verification-Bachelier/show/' + data.candidat_id}"><i class="fas fa-check"></i></a>
                        <a href="${'/demande/bachelier/' + data.candidat_id}"><i class="fas fa-eye"></i></a>
                    </div>
                </td> 
            </tr>
        `;
        body.appendChild(row);
    }

    universitaire(data) {
        const body = document.getElementById('body');
        const row = document.createElement('tr');

        // Formater la date
        const dateObj = new Date(data.created_at);
        const formattedDate = `${dateObj.getDate()}/${dateObj.getMonth() + 1}/${dateObj.getFullYear()}`;

        row.innerHTML = `
            <tr>
                <td>${data.id}</td>
                <td>${formattedDate}</td>
                <td>${data.candidat.NOM} ${data.candidat.PRENOM}</td>
                <td>${data.candidat.SEXE}</td>
                <td>${data.candidat.region.REGION}</td>
                <td>${data.candidat.universitaire.DERNIER_DIPLOME}</td>
                <td>${data.candidat.universitaire.DERNIER_FILIERE }</td>
                <td>${data.candidat.universitaire.ANNEE}</td>
                <td>
                    ${data.VERIFICATION
                        ? `<span class="badge bg-success"><i class="fas fa-check"></i> oui</span>`
                        : `<span class="badge bg-danger"><i class="far fa-times-circle"></i> non</span>`}
                </td> 
                <td>
                    <div class="d-flex flex-wrap gap-3">
                        <a href="${'/Verification-Universitaire/show/' + data.candidat_id}"><i class="fas fa-check"></i></a>
                        <a href="${'/demande/universitaire/' + data.candidat_id}"><i class="fas fa-eye"></i></a>
                    </div>
                </td> 
            </tr>
        `;
        body.appendChild(row);
    }

    ValidationBachelier(datas) {
        const body = document.getElementById('body');
        const row = document.createElement('tr');

        datas.forEach(data => {
            data.pays.forEach(pays => {
                // Formater la date
                const dateObj = new Date(data.created_at);
                const formattedDate = `${dateObj.getDate()}/${dateObj.getMonth() + 1}/${dateObj.getFullYear()}`;
        
                // Créer une nouvelle ligne pour chaque pays
                const row = document.createElement("tr");
        
                // Remplir la ligne avec les données
                row.innerHTML = `
                    <td>${pays.PAYS}</td>
                    <td>${data.id}</td>
                    <td>${formattedDate}</td>
                    <td>${data.candidat.NOM} ${data.candidat.PRENOM}</td>
                    <td>${data.candidat.SEXE}</td>
                    <td>${data.candidat.region.REGION}</td>
                    <td>${data.candidat.BACC_SERIE}</td>
                    <td>${data.candidat.BACC_MENTION}</td>
                    <td>${data.candidat.BACC_ANNEE}</td>
                    <td>${data.candidat.bachelier.MG}</td>
                    <td>${pays.pivot.SPECIALITE}</td>
                    <td>
                        ${pays.pivot.CONFIRMER
                            ? `<span class="badge bg-success"><i class="fas fa-check"></i> oui</span>`
                            : `<span class="badge bg-danger"><i class="far fa-times-circle"></i> non</span>`}
                    </td> 
                    <td>
                        <div class="d-flex flex-wrap gap-3">
                            <a href="${'/Verification-Bachelier/show/' + data.candidat_id}"><i class="fas fa-check"></i></a>
                            <a href="${'/demande/bachelier/' + data.candidat_id}"><i class="fas fa-eye"></i></a>
                        </div>
                    </td> 
                `;
        
                // Ajouter la ligne à la table
                body.appendChild(row);
            });
        });
        
       
    }

    

    //     let table = `
//     <tr>
//         <td>${data.id}</td>
//         <td>${formattedDate}</td>
//         <td>${data.candidat.NOM} ${data.candidat.PRENOM}</td>
//         <td>${data.candidat.SEXE}</td>
//         <td>${data.candidat.region.REGION}</td>
//         <td>${data.candidat.universitaire.DERNIER_DIPLOME}</td>
//         <td>${data.candidat.universitaire.DERNIER_FILIERE }</td>
//         <td>${data.candidat.universitaire.ANNEE}</td>
//         `

//          table =+  `  <td>  ${data.VERIFICATION
//                 ? `<span class="badge bg-success"><i class="fas fa-check"></i> oui</span>`
//                 : `<span class="badge bg-danger"><i class="far fa-times-circle"></i> non</span>`}
//         </td> 
//         <td>
//             <div class="d-flex flex-wrap gap-3">
//                 <a href="${'/Verification-Bachelier/show/' + data.crypt}"><i class="fas fa-check"></i></a>
//                 <a href="${'/demande/bachelier/' + data.crypt}"><i class="fas fa-eye"></i></a>
//             </div>
//         </td> 
//     </tr>
// `;
// row.appendChild(table)
// body.appendChild(row);
}

export const tableau = new tableaux();