// Page Infos : affiche boutique, FAQ (accordéon), équipe, et envoie le formulaire de contact
const retour = document.getElementById('retour');

function ajouterItem(liste, texte) {
  const li = document.createElement('li'); li.textContent = texte; liste.appendChild(li);
}
async function charger() {
  try {
    const data = await (await fetch('api/infos.php')).json();
    const b = data.boutique;
    ['Adresse : ' + b.adresse, 'Horaires : ' + b.horaires, 'Contact : ' + b.contact].forEach(t => ajouterItem(document.getElementById('boutique'), t));
    data.equipe.forEach(m => ajouterItem(document.getElementById('equipe'), m.nom + ' : ' + m.role));
    data.faq.forEach(q => { // Accordéon : le bouton montre ou cache la réponse
      const bouton = document.createElement('button'); bouton.className = 'infos-question'; bouton.textContent = q.question;
      const rep = document.createElement('div'); rep.className = 'infos-reponse'; rep.textContent = q.reponse; rep.hidden = true;
      bouton.addEventListener('click', () => { rep.hidden = !rep.hidden; });
      document.getElementById('faq').append(bouton, rep);
    });
  } catch (e) { retour.textContent = 'Impossible de charger les informations.'; }
}

document.getElementById('contact').addEventListener('submit', async (ev) => {
  ev.preventDefault();
  const f = ev.target;
  retour.className = 'infos-erreur';
  if (f.nom.value.trim() === '' || f.message.value.trim() === '') { retour.textContent = 'Nom et message obligatoires.'; return; }
  if (!/^[^@\s]+@[^@\s]+\.[^@\s]+$/.test(f.email.value)) { retour.textContent = 'E-mail invalide.'; return; }
  try {
    const r = await fetch('api/infos.php', { method: 'POST', headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ nom: f.nom.value, email: f.email.value, message: f.message.value }) });
    const data = await r.json();
    if (r.ok) { retour.className = 'infos-succes'; retour.textContent = data.message; f.reset(); }
    else retour.textContent = (data.erreurs || [data.erreur]).join(' - ');
  } catch (e) { retour.textContent = 'Erreur de connexion au serveur.'; }
});
charger();
