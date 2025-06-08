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
        nom: 'Super Admin',           // ← CORRIGÉ
        prenom: 'KhiaManagement',     // ← CORRIGÉ
        role: 'super_admin',          // ← CORRIGÉ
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

// Route activités
app.get('/api/activites', (req, res) => {
  console.log('🏃 /api/activites appelée');
  res.json({
    success: true,
    data: [
      {
        id: 1,
        nom: 'Football',
        description: 'Entraînement de football',
        date_debut: '2025-06-10',
        prix: 15.00,
        statut: 'ouverte'
      },
      {
        id: 2,
        nom: 'Tennis',
        description: 'Tournoi de tennis',
        date_debut: '2025-06-12',
        prix: 25.00,
        statut: 'complete'
      },
      {
        id: 3,
        nom: 'Yoga',
        description: 'Séance de yoga',
        date_debut: '2025-06-15',
        prix: 12.00,
        statut: 'ouverte'
      }
    ],
    count: 3
  });
});

// Route événements
app.get('/api/evenements', (req, res) => {
  console.log('📅 /api/evenements appelée');
  res.json({
    success: true,
    data: [
      {
        id: 1,
        titre: 'Tournoi de Football Inter-Clubs',
        description: 'Grand tournoi annuel de football entre clubs locaux',
        date_debut: '2025-06-20',
        date_fin: '2025-06-22',
        lieu: 'Complexe Sportif Municipal',
        organisateur: 'Club Sportif Municipal',
        participants_max: 100,
        participants_inscrits: 67,
        prix_inscription: 50.00,
        statut: 'ouvert'
      },
      {
        id: 2,
        titre: 'Soirée Gala de Fin de Saison',
        description: 'Soirée de remise des prix et célébration',
        date_debut: '2025-07-15',
        date_fin: '2025-07-15',
        lieu: 'Salle des Fêtes',
        organisateur: 'Bureau du Club',
        participants_max: 200,
        participants_inscrits: 150,
        prix_inscription: 30.00,
        statut: 'ouvert'
      },
      {
        id: 3,
        titre: 'Stage de Tennis Intensif',
        description: 'Stage de perfectionnement tennis pour jeunes',
        date_debut: '2025-07-01',
        date_fin: '2025-07-05',
        lieu: 'Courts de Tennis du Club',
        organisateur: 'Section Tennis',
        participants_max: 24,
        participants_inscrits: 24,
        prix_inscription: 120.00,
        statut: 'complet'
      }
    ],
    count: 3,
    message: 'Liste des événements récupérée avec succès'
  });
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
      },
      {
        id: 3,
        membre_id: 1,
        evenement_id: 1,
        evenement_titre: 'Tournoi de Football Inter-Clubs',
        membre_nom: 'Dupont',
        membre_prenom: 'Jean',
        date_inscription: '2025-06-03',
        statut: 'confirmee',
        prix_paye: 50.00
      },
      {
        id: 4,
        membre_id: 2,
        evenement_id: 2,
        evenement_titre: 'Soirée Gala de Fin de Saison',
        membre_nom: 'Martin',
        membre_prenom: 'Marie',
        date_inscription: '2025-06-04',
        statut: 'en_attente',
        prix_paye: 0.00
      },
      {
        id: 5,
        membre_id: 1,
        activite_id: 2,
        activite_nom: 'Tennis',
        membre_nom: 'Dupont',
        membre_prenom: 'Jean',
        date_inscription: '2025-06-05',
        statut: 'annulee',
        prix_paye: 0.00
      }
    ],
    count: 5,
    total_inscriptions_actives: 3,
    total_revenus: 77.00,
    message: 'Liste des inscriptions récupérée avec succès'
  });
});

// ✅ ===== ROUTES MEMBRES COMPLÈTES =====

// Route membres - Liste de tous les membres
app.get('/api/membres', (req, res) => {
  console.log('👥 /api/membres appelée');
  res.json({
    success: true,
    data: [
      {
        id: 1,
        nom: 'Dupont',
        prenom: 'Jean',
        email: 'jean.dupont@example.com',
        statut: 'actif',
        numero_adherent: 'ADH-20240101-001',
        role: 'membre',
        cotisation_payee: true,
        date_adhesion: '2024-01-01'
      },
      {
        id: 2,
        nom: 'Martin',
        prenom: 'Marie',
        email: 'marie.martin@example.com',
        statut: 'actif',
        numero_adherent: 'ADH-20240102-002',
        role: 'membre',
        cotisation_payee: true,
        date_adhesion: '2024-01-02'
      }
    ],
    count: 2
  });
});

// Route membres - Détails d'un membre spécifique
app.get('/api/membres/:id', (req, res) => {
  console.log('👤 /api/membres/:id appelée avec ID:', req.params.id);
  
  const membreId = parseInt(req.params.id);
  
  // Simulation d'un membre - remplacez par votre vraie DB
  const membre = {
    id: membreId,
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
  };

  res.json({
    success: true,
    data: membre
  });
});

// ✅ Route POST - CRÉER un nouveau membre
app.post('/api/membres', (req, res) => {
  console.log('📝 === CRÉATION MEMBRE ===');
  console.log('📝 /api/membres POST appelée');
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

    // ✅ Génération d'un nouvel ID
    const nouveauId = Date.now();

    // ✅ Création de l'objet membre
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

    console.log('✅ Nouveau membre créé:', nouveauMembre);
    
    // ✅ Réponse de succès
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

// ✅ Route PUT - MODIFIER un membre existant
app.put('/api/membres/:id', (req, res) => {
  console.log('📝 === MODIFICATION MEMBRE ===');
  console.log('📝 /api/membres PUT appelée');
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

    // ✅ Mise à jour des données
    const donneesModifiees = {
      ...req.body,
      id: membreId,
      updated_at: new Date().toISOString()
    };

    console.log('✅ Données modifiées:', donneesModifiees);

    res.status(200).json({
      success: true,
      message: 'Membre modifié avec succès',
      data: donneesModifiees
    });

    console.log('✅ Membre modifié avec succès, ID:', membreId);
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

// ✅ Route DELETE - SUPPRIMER un membre
app.delete('/api/membres/:id', (req, res) => {
  console.log('🗑️ === SUPPRESSION MEMBRE ===');
  console.log('🗑️ /api/membres DELETE appelée');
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

    // ✅ SIMULATION : Suppression de la DB
    // await database.membres.delete(membreId);

    res.status(200).json({
      success: true,
      message: 'Membre supprimé avec succès'
    });

    console.log('✅ Membre supprimé avec succès, ID:', membreId);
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

// ✅ ===== FIN ROUTES MEMBRES =====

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
        nombre_membres: 150,
        date_creation: '2020-01-15'
      }
    ],
    count: 1
  });
});

// Page d'accueil
app.get('/', (req, res) => {
  res.send(`
    <h1>🚀 KhiaManagement API - COMPLETE v2.1</h1>
    <p><strong>Status:</strong> <span style="color: green;">Express 4.x Running ✅</span></p>
    <p><strong>Port:</strong> ${port}</p>
    <p><strong>Time:</strong> ${new Date().toISOString()}</p>
    
    <h2>📡 API Endpoints COMPLETS:</h2>
    <ul>
      <li><a href="/api/ping">GET /api/ping</a> - Test connexion</li>
      <li>POST /api/auth/login - Connexion</li>
      <li><a href="/api/activites">GET /api/activites</a> - Liste activités</li>
      <li><a href="/api/evenements">GET /api/evenements</a> - Liste événements</li>
      <li><a href="/api/inscriptions">GET /api/inscriptions</a> - Liste inscriptions</li>
      <li><a href="/api/membres">GET /api/membres</a> - Liste membres</li>
      <li><strong style="color: green;">GET /api/membres/:id - Détails membre ✅ NOUVEAU</strong></li>
      <li><strong style="color: green;">POST /api/membres - Créer membre ✅ NOUVEAU</strong></li>
      <li><strong style="color: green;">PUT /api/membres/:id - Modifier membre ✅ NOUVEAU</strong></li>
      <li><strong style="color: green;">DELETE /api/membres/:id - Supprimer membre ✅ NOUVEAU</strong></li>
      <li><a href="/api/clubs">GET /api/clubs</a> - Informations club</li>
    </ul>
    
    <h3>🔐 Identifiants de test:</h3>
    <p><strong>Super Admin:</strong> admin@example.com / test123</p>
    <p><strong>Super Test:</strong> super@test.com / admin123</p>
    <p><strong>Membre:</strong> membre@example.com / test123</p>
    
    <h3>🧪 Tests rapides:</h3>
    <p><a href="/api/membres/1" target="_blank">Test GET /api/membres/1</a></p>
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
      'GET /api/evenements',
      'GET /api/inscriptions',
      'GET /api/membres',
      'GET /api/membres/:id',      // ✅ NOUVEAU
      'POST /api/membres',         // ✅ NOUVEAU
      'PUT /api/membres/:id',      // ✅ NOUVEAU
      'DELETE /api/membres/:id',   // ✅ NOUVEAU
      'GET /api/clubs'
    ]
  });
});

// Démarrage serveur
app.listen(port, '127.0.0.1', () => {
  console.log('');
  console.log('🚀 =======================================');
  console.log('🚀 KhiaManagement API v2.1 COMPLET !');
  console.log('🚀 =======================================');
  console.log(`📍 URL: http://127.0.0.1:${port}`);
  console.log(`📍 Test: http://127.0.0.1:${port}/api/ping`);
  console.log(`📍 Super Admin: admin@example.com / test123`);
  console.log(`📍 Super Test: super@test.com / admin123`);
  console.log(`📍 Membre: membre@example.com / test123`);
  console.log('');
  console.log('✅ ROUTES MEMBRES COMPLÈTES:');
  console.log('   GET    /api/membres           - Liste');
  console.log('   GET    /api/membres/:id       - Détails');
  console.log('   POST   /api/membres           - Créer ✅');
  console.log('   PUT    /api/membres/:id       - Modifier ✅');
  console.log('   DELETE /api/membres/:id       - Supprimer ✅');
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