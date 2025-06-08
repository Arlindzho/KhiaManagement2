const express = require('express');
const cors = require('cors');

const app = express();
const port = 8085;

// Middleware basique
app.use(cors());
app.use(express.json());

// Logging simple
app.use((req, res, next) => {
  console.log(`${new Date().toISOString()} - ${req.method} ${req.url}`);
  next();
});

// ✅ AJOUT : Base de données en mémoire pour stocker les données
let membresDatabase = [
  {
    id: 1,
    nom: 'Dupont',
    prenom: 'Jean',
    email: 'jean.dupont@example.com',
    telephone: '079 123 45 67',
    adresse: 'Rue de la Paix 123',
    code_postal: '1200',
    ville: 'Genève',
    date_naissance: '1990-05-15',
    numero_adherent: 'ADH-20240101-001',
    role: 'membre',
    statut: 'actif',
    date_adhesion: '2024-01-01',
    date_expiration: '2024-12-31',
    cotisation_payee: true,
    notes_admin: '',
    created_at: '2024-01-01T00:00:00.000Z',
    updated_at: '2024-01-01T00:00:00.000Z'
  },
  {
    id: 2,
    nom: 'Martin',
    prenom: 'Marie',
    email: 'marie.martin@example.com',
    telephone: '079 987 65 43',
    adresse: 'Avenue du Lac 45',
    code_postal: '1207',
    ville: 'Genève',
    date_naissance: '1985-03-22',
    numero_adherent: 'ADH-20240102-002',
    role: 'membre',
    statut: 'actif',
    date_adhesion: '2024-01-02',
    date_expiration: '2024-12-31',
    cotisation_payee: true,
    notes_admin: '',
    created_at: '2024-01-02T00:00:00.000Z',
    updated_at: '2024-01-02T00:00:00.000Z'
  }
];

let activitesDatabase = [
  {
    id: 1,
    nom: 'Football',
    description: 'Entraînement de football',
    date_debut: '2025-06-10',
    jour_semaine: 'Lundi',
    heure_debut: '18:00:00',
    heure_fin: '20:00:00',
    lieu: 'Terrain de football',
    capacite_max: 20,
    prix_mensuel: 15.00,
    niveau_requis: 'Tous niveaux',
    materiel_requis: 'Chaussures de foot, maillot',
    est_active: true,
    created_at: '2024-01-01T00:00:00.000Z',
    updated_at: '2024-01-01T00:00:00.000Z'
  },
  {
    id: 2,
    nom: 'Tennis',
    description: 'Tournoi de tennis',
    date_debut: '2025-06-12',
    jour_semaine: 'Mercredi',
    heure_debut: '17:00:00',
    heure_fin: '19:00:00',
    lieu: 'Courts de tennis',
    capacite_max: 16,
    prix_mensuel: 25.00,
    niveau_requis: 'Intermédiaire',
    materiel_requis: 'Raquette, balles',
    est_active: true,
    created_at: '2024-01-01T00:00:00.000Z',
    updated_at: '2024-01-01T00:00:00.000Z'
  }
];

let evenementsDatabase = [
  {
    id: 1,
    nom: 'Tournoi de Football Inter-Clubs',
    description: 'Grand tournoi annuel de football entre clubs locaux',
    date: '2025-06-20',
    heure_debut: '09:00:00',
    heure_fin: '18:00:00',
    lieu: 'Complexe Sportif Municipal',
    adresse: 'Route du Sport 123, Genève',
    prix: 50.00,
    prix_membre: 30.00,
    capacite_max: 100,
    organisateur: 'Club Sportif Municipal',
    statut: 'actif',
    inscription_requise: true,
    created_at: '2024-01-01T00:00:00.000Z',
    updated_at: '2024-01-01T00:00:00.000Z'
  }
];

// Route ping - Test de connexion
app.get('/api/ping', (req, res) => {
  console.log('🏓 /api/ping appelée');
  res.json({
    message: 'API connectée avec succès!',
    timestamp: new Date().toISOString(),
    status: 'success',
    server: 'Express 4.x - UPDATED',
    version: '2.0.0'
  });
});

// Route login - CORRIGÉE
app.post('/api/auth/login', (req, res) => {
  console.log('🔐 /api/auth/login appelée');
  console.log('Body:', req.body);
  
  const { email, password } = req.body;
  
  // Super Admin (admin@example.com)
  if (email === 'admin@example.com' && password === 'test123') {
    console.log('✅ Connexion Super Admin réussie');
    res.json({
      success: true,
      token: 'super_admin_token_' + Date.now(),
      user: {
        id: 1,
        email: email,
        nom: 'Super Admin',
        prenom: 'KhiaManagement',
        role: 'super_admin',
        type: 'admin',
        permissions: [
          'create_activites',
          'edit_activites', 
          'delete_activites',
          'create_evenements',
          'edit_evenements',
          'delete_evenements',
          'create_membres',
          'edit_membres',
          'delete_membres',
          'view_statistics',
          'manage_club'
        ],
        is_admin: true,
        is_super_admin: true
      }
    });
  } 
  // Super Admin Test (super@test.com)
  else if (email === 'super@test.com' && password === 'admin123') {
    console.log('✅ Connexion Super Admin (test) réussie');
    res.json({
      success: true,
      token: 'super_test_token_' + Date.now(),
      user: {
        id: 100,
        email: email,
        nom: 'SUPER ADMIN',
        prenom: 'TEST',
        role: 'super_admin',
        type: 'admin',
        permissions: ['ALL'],
        is_admin: true,
        is_super_admin: true
      }
    });
  }
  // Membre normal (membre@example.com)
  else if (email === 'membre@example.com' && password === 'test123') {
    console.log('✅ Connexion Membre réussie');
    res.json({
      success: true,
      token: 'membre_token_' + Date.now(),
      user: {
        id: 2,
        email: email,
        nom: 'Dupont',
        prenom: 'Jean',
        role: 'membre',
        type: 'membre',
        permissions: [
          'view_activites',
          'view_evenements',
          'create_inscriptions'
        ],
        is_admin: false,
        is_super_admin: false
      }
    });
  }
  else {
    console.log('❌ Identifiants invalides');
    res.status(401).json({ 
      message: 'Identifiants invalides',
      debug: 'Utilisez admin@example.com / test123 (Super Admin) ou membre@example.com / test123 (Membre) ou super@test.com / admin123 (Super Test)'
    });
  }
});

// ===== ROUTES MEMBRES AVEC SAUVEGARDE RÉELLE =====

// ✅ GET /api/membres - Liste des membres
app.get('/api/membres', (req, res) => {
  console.log('👥 /api/membres appelée');
  console.log(`📊 Nombre de membres en base: ${membresDatabase.length}`);
  
  res.json({
    success: true,
    data: membresDatabase,
    count: membresDatabase.length
  });
});

// ✅ GET /api/membres/:id - Détails d'un membre
app.get('/api/membres/:id', (req, res) => {
  console.log('👤 /api/membres/:id appelée avec ID:', req.params.id);
  
  const membreId = parseInt(req.params.id);
  const membre = membresDatabase.find(m => m.id === membreId);
  
  if (membre) {
    res.json({
      success: true,
      data: membre
    });
  } else {
    res.status(404).json({
      success: false,
      error: 'Membre introuvable'
    });
  }
});

// ✅ POST /api/membres - CRÉER un nouveau membre (AVEC SAUVEGARDE)
app.post('/api/membres', (req, res) => {
  console.log('📝 === CRÉATION MEMBRE AVEC SAUVEGARDE ===');
  console.log('📤 Données reçues:', req.body);
  
  try {
    const {
      prenom, nom, email, telephone, adresse, code_postal, ville,
      date_naissance, numero_adherent, role, statut, date_adhesion,
      date_expiration, cotisation_payee, notes_admin
    } = req.body;

    // ✅ Validation basique
    if (!prenom || !nom || !email || !numero_adherent) {
      console.log('❌ Validation échouée - champs manquants');
      return res.status(400).json({
        success: false,
        error: 'Les champs prénom, nom, email et numéro d\'adhérent sont obligatoires'
      });
    }

    // ✅ Validation email
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(email)) {
      console.log('❌ Validation échouée - email invalide');
      return res.status(400).json({
        success: false,
        error: 'Format d\'email invalide'
      });
    }

    // ✅ Vérifier unicité email et numéro adhérent
    const emailExists = membresDatabase.find(m => m.email === email);
    const numeroExists = membresDatabase.find(m => m.numero_adherent === numero_adherent);
    
    if (emailExists) {
      return res.status(400).json({
        success: false,
        error: 'Cet email est déjà utilisé'
      });
    }
    
    if (numeroExists) {
      return res.status(400).json({
        success: false,
        error: 'Ce numéro d\'adhérent est déjà utilisé'
      });
    }

    // ✅ Génération d'un nouvel ID unique
    const nouveauId = Date.now();

    // ✅ Création de l'objet membre complet
    const nouveauMembre = {
      id: nouveauId,
      prenom: prenom,
      nom: nom,
      email: email,
      telephone: telephone || '',
      adresse: adresse || '',
      code_postal: code_postal || '',
      ville: ville || '',
      date_naissance: date_naissance || null,
      numero_adherent: numero_adherent,
      role: role || 'membre',
      statut: statut || 'en_attente',
      date_adhesion: date_adhesion || new Date().toISOString().split('T')[0],
      date_expiration: date_expiration || null,
      cotisation_payee: cotisation_payee || false,
      notes_admin: notes_admin || '',
      created_at: new Date().toISOString(),
      updated_at: new Date().toISOString()
    };

    // ✅ SAUVEGARDE RÉELLE EN MÉMOIRE
    membresDatabase.push(nouveauMembre);
    
    console.log('✅ Nouveau membre sauvegardé:', nouveauMembre);
    console.log(`📊 Total membres maintenant: ${membresDatabase.length}`);
    
    // ✅ Réponse de succès avec le membre créé
    res.status(201).json({
      success: true,
      message: 'Membre créé avec succès',
      data: nouveauMembre
    });

    console.log('✅ Membre sauvegardé avec succès, ID:', nouveauId);
    console.log('📝 === FIN CRÉATION MEMBRE ===');

  } catch (error) {
    console.error('❌ Erreur lors de la création du membre:', error);
    
    res.status(500).json({
      success: false,
      error: 'Erreur interne du serveur lors de la création du membre',
      details: error.message
    });
  }
});

// ✅ PUT /api/membres/:id - MODIFIER un membre (AVEC SAUVEGARDE)
app.put('/api/membres/:id', (req, res) => {
  console.log('📝 === MODIFICATION MEMBRE AVEC SAUVEGARDE ===');
  console.log('🆔 ID membre:', req.params.id);
  console.log('📤 Données reçues:', req.body);
  
  try {
    const membreId = parseInt(req.params.id);
    
    if (!membreId || isNaN(membreId)) {
      console.log('❌ ID de membre invalide');
      return res.status(400).json({
        success: false,
        error: 'ID de membre invalide'
      });
    }

    // ✅ Trouver le membre à modifier
    const membreIndex = membresDatabase.findIndex(m => m.id === membreId);
    
    if (membreIndex === -1) {
      return res.status(404).json({
        success: false,
        error: 'Membre introuvable'
      });
    }

    // ✅ Mise à jour des données (garder l'ID et les dates de création)
    const membreModifie = {
      ...membresDatabase[membreIndex],
      ...req.body,
      id: membreId, // Garder l'ID original
      created_at: membresDatabase[membreIndex].created_at, // Garder la date de création
      updated_at: new Date().toISOString() // Mettre à jour la date de modification
    };

    // ✅ SAUVEGARDE RÉELLE EN MÉMOIRE
    membresDatabase[membreIndex] = membreModifie;

    console.log('✅ Membre modifié avec succès:', membreModifie);

    res.status(200).json({
      success: true,
      message: 'Membre modifié avec succès',
      data: membreModifie
    });

    console.log('📝 === FIN MODIFICATION MEMBRE ===');

  } catch (error) {
    console.error('❌ Erreur lors de la modification du membre:', error);
    
    res.status(500).json({
      success: false,
      error: 'Erreur interne du serveur lors de la modification du membre',
      details: error.message
    });
  }
});

// ✅ DELETE /api/membres/:id - SUPPRIMER un membre (AVEC SAUVEGARDE)
app.delete('/api/membres/:id', (req, res) => {
  console.log('🗑️ === SUPPRESSION MEMBRE AVEC SAUVEGARDE ===');
  console.log('🆔 ID membre:', req.params.id);
  
  try {
    const membreId = parseInt(req.params.id);
    
    if (!membreId || isNaN(membreId)) {
      console.log('❌ ID de membre invalide');
      return res.status(400).json({
        success: false,
        error: 'ID de membre invalide'
      });
    }

    // ✅ Trouver et supprimer le membre
    const membreIndex = membresDatabase.findIndex(m => m.id === membreId);
    
    if (membreIndex === -1) {
      return res.status(404).json({
        success: false,
        error: 'Membre introuvable'
      });
    }

    // ✅ SUPPRESSION RÉELLE EN MÉMOIRE
    const membreSupprime = membresDatabase.splice(membreIndex, 1)[0];

    console.log('✅ Membre supprimé avec succès:', membreSupprime);
    console.log(`📊 Total membres maintenant: ${membresDatabase.length}`);

    res.status(200).json({
      success: true,
      message: 'Membre supprimé avec succès'
    });

    console.log('🗑️ === FIN SUPPRESSION MEMBRE ===');

  } catch (error) {
    console.error('❌ Erreur lors de la suppression du membre:', error);
    
    res.status(500).json({
      success: false,
      error: 'Erreur interne du serveur lors de la suppression du membre',
      details: error.message
    });
  }
});

// ===== ROUTES ACTIVITÉS AVEC SAUVEGARDE =====

// ✅ GET /api/activites - Liste des activités
app.get('/api/activites', (req, res) => {
  console.log('🏃 /api/activites appelée');
  console.log(`📊 Nombre d'activités en base: ${activitesDatabase.length}`);
  
  res.json({
    success: true,
    data: activitesDatabase,
    count: activitesDatabase.length
  });
});

// ✅ POST /api/activites - CRÉER une nouvelle activité
app.post('/api/activites', (req, res) => {
  console.log('📝 === CRÉATION ACTIVITÉ AVEC SAUVEGARDE ===');
  console.log('📤 Données reçues:', req.body);
  
  try {
    const nouveauId = Date.now();
    
    const nouvelleActivite = {
      id: nouveauId,
      ...req.body,
      created_at: new Date().toISOString(),
      updated_at: new Date().toISOString()
    };

    // ✅ SAUVEGARDE RÉELLE EN MÉMOIRE
    activitesDatabase.push(nouvelleActivite);
    
    console.log('✅ Nouvelle activité sauvegardée:', nouvelleActivite);
    console.log(`📊 Total activités maintenant: ${activitesDatabase.length}`);
    
    res.status(201).json({
      success: true,
      message: 'Activité créée avec succès',
      data: nouvelleActivite
    });

  } catch (error) {
    console.error('❌ Erreur lors de la création de l\'activité:', error);
    res.status(500).json({
      success: false,
      error: 'Erreur interne du serveur',
      details: error.message
    });
  }
});

// ===== ROUTES ÉVÉNEMENTS AVEC SAUVEGARDE =====

// ✅ GET /api/evenements - Liste des événements
app.get('/api/evenements', (req, res) => {
  console.log('📅 /api/evenements appelée');
  console.log(`📊 Nombre d'événements en base: ${evenementsDatabase.length}`);
  
  res.json({
    success: true,
    data: evenementsDatabase,
    count: evenementsDatabase.length
  });
});

// ✅ POST /api/evenements - CRÉER un nouvel événement
app.post('/api/evenements', (req, res) => {
  console.log('📝 === CRÉATION ÉVÉNEMENT AVEC SAUVEGARDE ===');
  console.log('📤 Données reçues:', req.body);
  
  try {
    const nouveauId = Date.now();
    
    const nouvelEvenement = {
      id: nouveauId,
      ...req.body,
      created_at: new Date().toISOString(),
      updated_at: new Date().toISOString()
    };

    // ✅ SAUVEGARDE RÉELLE EN MÉMOIRE
    evenementsDatabase.push(nouvelEvenement);
    
    console.log('✅ Nouvel événement sauvegardé:', nouvelEvenement);
    console.log(`📊 Total événements maintenant: ${evenementsDatabase.length}`);
    
    res.status(201).json({
      success: true,
      message: 'Événement créé avec succès',
      data: nouvelEvenement
    });

  } catch (error) {
    console.error('❌ Erreur lors de la création de l\'événement:', error);
    res.status(500).json({
      success: false,
      error: 'Erreur interne du serveur',
      details: error.message
    });
  }
});

// Route inscriptions
app.get('/api/inscriptions', (req, res) => {
  console.log('📝 /api/inscriptions appelée');
  res.json({
    success: true,
    data: [
      {
        id: 1,
        membre_id: 1,
        activite_id: 1,
        activite_nom: 'Football',
        membre_nom: 'Dupont',
        membre_prenom: 'Jean',
        date_inscription: '2025-06-01',
        statut: 'confirmee',
        prix_paye: 15.00
      },
      {
        id: 2,
        membre_id: 2,
        activite_id: 3,
        activite_nom: 'Yoga',
        membre_nom: 'Martin',
        membre_prenom: 'Marie',
        date_inscription: '2025-06-02',
        statut: 'confirmee',
        prix_paye: 12.00
      }
    ],
    count: 2,
    total_inscriptions_actives: 2,
    total_revenus: 27.00,
    message: 'Liste des inscriptions récupérée avec succès'
  });
});

// Route clubs
app.get('/api/clubs', (req, res) => {
  console.log('🏢 /api/clubs appelée');
  res.json({
    success: true,
    data: [
      {
        id: 1,
        nom: 'Club Sportif Municipal',
        description: 'Club de sport local avec diverses activités',
        adresse: '123 Rue du Sport, 75001 Paris',
        telephone: '01 23 45 67 89',
        email: 'contact@clubsport.fr',
        president: 'Jean Dupont',
        nombre_membres: membresDatabase.length, // ✅ Nombre réel
        date_creation: '2020-01-15'
      }
    ],
    count: 1
  });
});

// Page d'accueil
app.get('/', (req, res) => {
  res.send(`
    <h1>🚀 KhiaManagement API - COMPLETE v2.2 AVEC SAUVEGARDE</h1>
    <p><strong>Status:</strong> <span style="color: green;">Express 4.x Running ✅</span></p>
    <p><strong>Port:</strong> ${port}</p>
    <p><strong>Time:</strong> ${new Date().toISOString()}</p>
    <p><strong>Membres en base:</strong> ${membresDatabase.length}</p>
    <p><strong>Activités en base:</strong> ${activitesDatabase.length}</p>
    <p><strong>Événements en base:</strong> ${evenementsDatabase.length}</p>
    
    <h2>📡 API Endpoints COMPLETS:</h2>
    <ul>
      <li><a href="/api/ping">GET /api/ping</a> - Test connexion</li>
      <li>POST /api/auth/login - Connexion</li>
      <li><a href="/api/activites">GET /api/activites</a> - Liste activités</li>
      <li><a href="/api/evenements">GET /api/evenements</a> - Liste événements</li>
      <li><a href="/api/inscriptions">GET /api/inscriptions</a> - Liste inscriptions</li>
      <li><a href="/api/membres">GET /api/membres</a> - Liste membres</li>
      <li><strong style="color: green;">GET /api/membres/:id - Détails membre ✅</strong></li>
      <li><strong style="color: green;">POST /api/membres - Créer membre ✅ AVEC SAUVEGARDE</strong></li>
      <li><strong style="color: green;">PUT /api/membres/:id - Modifier membre ✅ AVEC SAUVEGARDE</strong></li>
      <li><strong style="color: green;">DELETE /api/membres/:id - Supprimer membre ✅ AVEC SAUVEGARDE</strong></li>
      <li><a href="/api/clubs">GET /api/clubs</a> - Informations club</li>
    </ul>
    
    <h3>🔐 Identifiants de test:</h3>
    <p><strong>Super Admin:</strong> admin@example.com / test123</p>
    <p><strong>Super Test:</strong> super@test.com / admin123</p>
    <p><strong>Membre:</strong> membre@example.com / test123</p>
  `);
});

// 404 pour API
app.use('/api/*', (req, res) => {
  console.log('❌ Route non trouvée:', req.url);
  res.status(404).json({
    error: 'Route API non trouvée',
    path: req.url,
    available_routes: [
      'GET /api/ping',
      'POST /api/auth/login', 
      'GET /api/activites',
      'POST /api/activites',
      'GET /api/evenements',
      'POST /api/evenements',
      'GET /api/inscriptions',
      'GET /api/membres',
      'GET /api/membres/:id',
      'POST /api/membres',
      'PUT /api/membres/:id',
      'DELETE /api/membres/:id',
      'GET /api/clubs'
    ]
  });
});

// Démarrage serveur
app.listen(port, '127.0.0.1', () => {
  console.log('');
  console.log('🚀 =======================================');
  console.log('🚀 KhiaManagement API v2.2 AVEC SAUVEGARDE !');
  console.log('🚀 =======================================');
  console.log(`📍 URL: http://127.0.0.1:${port}`);
  console.log(`📍 Test: http://127.0.0.1:${port}/api/ping`);
  console.log(`📍 Super Admin: admin@example.com / test123`);
  console.log(`📍 Super Test: super@test.com / admin123`);
  console.log(`📍 Membre: membre@example.com / test123`);
  console.log('');
  console.log('✅ DONNÉES EN MÉMOIRE:');
  console.log(`   📊 ${membresDatabase.length} membres initiaux`);
  console.log(`   📊 ${activitesDatabase.length} activités initiales`);
  console.log(`   📊 ${evenementsDatabase.length} événements initiaux`);
  console.log('');
  console.log('✅ ROUTES AVEC SAUVEGARDE RÉELLE:');
  console.log('   GET    /api/membres           - Liste ✅');
  console.log('   GET    /api/membres/:id       - Détails ✅');
  console.log('   POST   /api/membres           - Créer + SAUVEGARDER ✅');
  console.log('   PUT    /api/membres/:id       - Modifier + SAUVEGARDER ✅');
  console.log('   DELETE /api/membres/:id       - Supprimer + SAUVEGARDER ✅');
  console.log('   POST   /api/activites         - Créer + SAUVEGARDER ✅');
  console.log('   POST   /api/evenements        - Créer + SAUVEGARDER ✅');
  console.log('🚀 =======================================');
  console.log('');
});

// Gestion d'erreurs
process.on('uncaughtException', (err) => {
  console.error('❌ Erreur:', err.message);
});

process.on('unhandledRejection', (reason) => {
  console.error('❌ Promesse rejetée:', reason);
});