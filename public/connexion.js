
// Page Connexion : onglets, validation client, appels à api/connexion.php
const message = document.getElementById('message');
const formC = document.getElementById('form-connexion');
const formI = document.getElementById('form-inscription');

// Bascule entre les deux onglets
function afficherOnglet(connexion) {
  formC.hidden = !connexion; formI.hidden = connexion;
  document.getElementById('onglet-connexion').classList.toggle('actif', connexion);
  document.getElementById('onglet-inscription').classList.toggle('actif', !connexion);
  message.textContent = '';
}
document.getElementById('onglet-connexion').addEventListener('click', () => afficherOnglet(true));
document.getElementById('onglet-inscription').addEventListener('click', () => afficherOnglet(false));

// Envoie une action en POST et renvoie [statut, données]
async function envoyer(corps) {
  const r = await fetch('api/connexion.php', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(corps) });
  return [r.status, await r.json()];
}
const emailValide = e => /^[^@\s]+@[^@\s]+\.[^@\s]+$/.test(e);


formC.addEventListener('submit', async (ev) => {
  ev.preventDefault();
  message.className = 'connexion-erreur';
  if (!emailValide(formC.email.value) || formC.mdp.value === '') { message.textContent = 'E-mail ou mot de passe manquant.'; return; }
  try {
    const [statut, data] = await envoyer({ action: 'connexion', email: formC.email.value, mdp: formC.mdp.value });
    if (statut === 200) window.location.href = 'index.html'; // connexion réussie
    else message.textContent = data.erreur;
  } catch (e) { message.textContent = 'Erreur de connexion au serveur.'; }
});

formI.addEventListener('submit', async (ev) => {
  ev.preventDefault();
  message.className = 'connexion-erreur';
  if (formI.nom.value.trim() === '') { message.textContent = 'Nom obligatoire.'; return; }
  if (!emailValide(formI.email.value)) { message.textContent = 'E-mail invalide.'; return; }
  if (formI.mdp.value.length < 8) { message.textContent = 'Mot de passe : 8 caractères minimum.'; return; }
  if (formI.mdp.value !== formI.confirmation.value) { message.textContent = 'La confirmation est différente.'; return; }
  try {
    const [statut, data] = await envoyer({ action: 'inscription', nom: formI.nom.value, email: formI.email.value, mdp: formI.mdp.value, confirmation: formI.confirmation.value });
    if (statut === 201) { message.className = 'connexion-succes'; formI.reset(); afficherOnglet(true); message.textContent = data.message; }
    else message.textContent = data.erreur;
  } catch (e) { message.textContent = 'Erreur de connexion au serveur.'; }
});
cat >> public/connexion.js << 'EOF'

document.getElementById('deconnexion').addEventListener('click', async () => {
  await envoyer({ action: 'deconnexion' });
  window.location.reload();
});

// Au chargement : une session existe-t-elle ?
(async function () {
  try {
    const etat = await (await fetch('api/connexion.php')).json();
    if (etat.connecte) {
      document.getElementById('salut').textContent = 'Bonjour ' + etat.nom;
      document.getElementById('salut').hidden = false;
      document.getElementById('deconnexion').hidden = false;
      document.getElementById('zone').hidden = true;
    }
  } catch (e) { /* on affiche simplement les formulaires */ }
})();

