// routes/membres.js
const express = require('express');
const router = express.Router();

// ✅ GET /api/membres - Liste des membres (déjà existant)
router.get('/', (req, res) => {
  console.log('📋 === LISTE DES MEMBRES ===');
  
  // Vos données existantes ici
  const membres = [
    {
      id: 1,
      nom: "Dupont",
      prenom: "Jean", 
      email: "jean.dupont@example.com",
      statut: "actif",
      role: "membre",
      numero_adherent: "ADH-20240101-001",
      cotisation_payee: true
    },
    {
      id: 2,
      nom: "Martin",
      prenom: "Marie",
      email: "marie.martin@example.com", 
      statut: "actif",
      role: "membre",
      numero_adherent: "ADH-20240102-002",
      cotisation_payee: true
    }
  ];

  res.json({
    success: true,
    count: membres.length,
    data: membres
  });
});

// ✅ GET /api/membres/:id - Détails d'un membre
router.get('/:id', (req, res) => {
  console.log('👤 === DÉTAILS MEMBRE ===');
  console.log('🆔 ID demandé:', req.params.id);
  
  const membreId = parseInt(req.params.id);
  
  // SIMULATION - remplacez par votre vraie DB
  const membre = {
    id: membreId,
    nom: "Dupont",
    prenom: "Jean",
    email: "jean.dupont@example.com",
    telephone: "079 123 45 67",
    adresse: "Rue de la Paix 123",
    code_postal: "1200",
    ville: "Genève",
    date_naissance: "1990-05-15",
    numero_adherent: "ADH-20240101-001",
    role: "membre",
    statut: "actif",
    date_adhesion: "2024-01-01",
    date_expiration: "2024-12-31",
    cotisation_payee: true,
    notes_admin: ""
  };

  res.json({
    success: true,
    data: membre
  });
});

// ✅ POST /api/membres - Créer un nouveau membre
router.post('/', (req, res) => {
  console.log('📝 === CRÉATION NOUVEAU MEMBRE ===');
  console.log('📤 Données reçues:', req.body);
  
  try {
    const {
      prenom, nom, email, telephone, adresse, code_postal, ville,
      date_naissance, numero_adherent, role, statut, date_adhesion,
      date_expiration, cotisation_payee, notes_admin
    } = req.body;

    // Validation basique
    if (!prenom || !nom || !email || !numero_adherent) {
      return res.status(400).json({
        success: false,
        error: 'Les champs prénom, nom, email et numéro d\'adhérent sont obligatoires'
      });
    }

    // Validation email
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(email)) {
      return res.status(400).json({
        success: false,
        error: 'Format d\'email invalide'
      });
    }

    // Génération ID
    const nouveauId = Date.now();

    // Création de l'objet membre
    const nouveauMembre = {
      id: nouveauId,
      prenom, nom, email, telephone: telephone || '',
      adresse: adresse || '', code_postal: code_postal || '',
      ville: ville || '', date_naissance: date_naissance || null,
      numero_adherent, role: role || 'membre',
      statut: statut || 'en_attente',
      date_adhesion: date_adhesion || new Date().toISOString().split('T')[0],
      date_expiration: date_expiration || null,
      cotisation_payee: cotisation_payee || false,
      notes_admin: notes_admin || '',
      created_at: new Date().toISOString(),
      updated_at: new Date().toISOString()
    };

    console.log('✅ Nouveau membre créé:', nouveauMembre);

    // SIMULATION - remplacez par votre vraie DB
    // await database.membres.create(nouveauMembre);
    
    res.status(201).json({
      success: true,
      message: 'Membre créé avec succès',
      data: nouveauMembre
    });

  } catch (error) {
    console.error('❌ Erreur création membre:', error);
    res.status(500).json({
      success: false,
      error: 'Erreur interne du serveur',
      details: error.message
    });
  }
});

// ✅ PUT /api/membres/:id - Modifier un membre
router.put('/:id', (req, res) => {
  console.log('📝 === MODIFICATION MEMBRE ===');
  console.log('🆔 ID:', req.params.id);
  console.log('📤 Données:', req.body);
  
  try {
    const membreId = parseInt(req.params.id);
    
    if (!membreId || isNaN(membreId)) {
      return res.status(400).json({
        success: false,
        error: 'ID de membre invalide'
      });
    }

    const donneesModifiees = {
      ...req.body,
      id: membreId,
      updated_at: new Date().toISOString()
    };

    console.log('✅ Données modifiées:', donneesModifiees);

    // SIMULATION - remplacez par votre vraie DB
    // await database.membres.update(membreId, donneesModifiees);

    res.status(200).json({
      success: true,
      message: 'Membre modifié avec succès',
      data: donneesModifiees
    });

  } catch (error) {
    console.error('❌ Erreur modification membre:', error);
    res.status(500).json({
      success: false,
      error: 'Erreur interne du serveur',
      details: error.message
    });
  }
});

// ✅ DELETE /api/membres/:id - Supprimer un membre
router.delete('/:id', (req, res) => {
  console.log('🗑️ === SUPPRESSION MEMBRE ===');
  console.log('🆔 ID:', req.params.id);
  
  try {
    const membreId = parseInt(req.params.id);
    
    if (!membreId || isNaN(membreId)) {
      return res.status(400).json({
        success: false,
        error: 'ID de membre invalide'
      });
    }

    // SIMULATION - remplacez par votre vraie DB
    // await database.membres.delete(membreId);

    res.status(200).json({
      success: true,
      message: 'Membre supprimé avec succès'
    });

  } catch (error) {
    console.error('❌ Erreur suppression membre:', error);
    res.status(500).json({
      success: false,
      error: 'Erreur interne du serveur',
      details: error.message
    });
  }
});

module.exports = router;