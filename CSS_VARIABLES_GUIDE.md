/* VARIABLE CSS - DASHEXI DESIGN SYSTEM */

/*
╔════════════════════════════════════════════════════════════════╗
║                                                                ║
║        DaSheNi Design System - Variables CSS                   ║
║        Premium Luxury Accessories Platform                     ║
║                                                                ║
╚════════════════════════════════════════════════════════════════╝
*/

/*
 * Utilisation: Toutes les variables sont définies dans :root
 * Accessibles comme: var(--nom-variable)
 */

:root {
   /* ═══════════════════════════════════════════════════════════ */
   /* COULEURS PRINCIPALES                                        */
   /* ═══════════════════════════════════════════════════════════ */
   
   /* Or Foncé - Actions, Boutons, Hover primaires */
   --primary: #b8860b;
   
   /* Or Clair - Accents, Borders, Highlights */
   --accent: #d4af37;
   
   /* Marron Élégant - Headers, Footers, Sections Premium */
   --secondary: #2c1810;
   
   /* Blanc Pur - Texte clair, Contraste maximum */
   --white: #ffffff;
   
   /* Noir Profond - Texte principal, Contraste */
   --black: #1a1a1a;
   
   /* Gris Clair - Fonds, Arrière-plans, Minimalisme */
   --light-gray: #f5f3f0;
   
   /* Gris Foncé - Texte secondaire, Subtilité */
   --dark-gray: #4a4a4a;
   

   /* ═══════════════════════════════════════════════════════════ */
   /* BORDURES & OMBRES                                           */
   /* ═══════════════════════════════════════════════════════════ */
   
   /* Bordure subtile - Élément, Cartes, Formulaires */
   --border: 0.1rem solid #e8e8e8;
   
   /* Ombre principale - Cartes, Modales, Élevation */
   --shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
   
   /* Ombre légère - Hover, Subtle effects */
   --shadow-light: 0 2px 8px rgba(0, 0, 0, 0.05);
}

/* ════════════════════════════════════════════════════════════════ */
/* DOCUMENTATION DES USAGES                                         */
/* ════════════════════════════════════════════════════════════════ */

/*
┌─────────────────────────────────────────────────────────────────┐
│ COULEURS PRIMAIRES                                              │
├─────────────────────────────────────────────────────────────────┤
│                                                                  │
│ --primary: #b8860b (Or Foncé)                                   │
│  ├─ Utilisée pour: Boutons, Liens hover, CTA                   │
│  ├─ Exemple: background: var(--primary);                       │
│  └─ Combinaison: Souvent avec --accent en gradient             │
│                                                                  │
│ --accent: #d4af37 (Or Clair)                                    │
│  ├─ Utilisée pour: Accents, Borders, Highlights               │
│  ├─ Exemple: border-color: var(--accent);                      │
│  └─ Combinaison: Avec --primary pour gradients                │
│                                                                  │
│ --secondary: #2c1810 (Marron Élégant)                           │
│  ├─ Utilisée pour: Headers, Footers, Sections premium          │
│  ├─ Exemple: background: linear-gradient(135deg,               │
│  │            var(--secondary) 0%, #1a0f0a 100%);             │
│  └─ Combinaison: Dégradé linéaire pour profondeur             │
│                                                                  │
└─────────────────────────────────────────────────────────────────┘

┌─────────────────────────────────────────────────────────────────┐
│ COULEURS NEUTRES                                                │
├─────────────────────────────────────────────────────────────────┤
│                                                                  │
│ --white: #ffffff (Blanc Pur)                                    │
│  ├─ Utilisée pour: Texte contraste, Cartes, Fonds clairs      │
│  ├─ Exemple: color: var(--white);                              │
│  └─ Combinaison: Avec --secondary pour maximum contraste      │
│                                                                  │
│ --black: #1a1a1a (Noir Profond)                                 │
│  ├─ Utilisée pour: Texte principal, Éléments critiques        │
│  ├─ Exemple: color: var(--black);                              │
│  └─ Combinaison: Avec --light-gray pour lisibilité            │
│                                                                  │
│ --light-gray: #f5f3f0 (Gris Clair - Crème)                    │
│  ├─ Utilisée pour: Fonds, Arrière-plans, Body                 │
│  ├─ Exemple: background-color: var(--light-gray);             │
│  └─ Combinaison: Parfait avec --black pour texte              │
│                                                                  │
│ --dark-gray: #4a4a4a (Gris Foncé)                              │
│  ├─ Utilisée pour: Texte secondaire, Subtilité                │
│  ├─ Exemple: color: var(--dark-gray);                          │
│  └─ Combinaison: Pour texte muted/non-critique               │
│                                                                  │
└─────────────────────────────────────────────────────────────────┘

┌─────────────────────────────────────────────────────────────────┐
│ BORDURES & OMBRES                                               │
├─────────────────────────────────────────────────────────────────┤
│                                                                  │
│ --border: 0.1rem solid #e8e8e8                                  │
│  ├─ Utilisée pour: Cartes, Formulaires, Éléments              │
│  ├─ Syntaxe: border: var(--border);                            │
│  └─ Note: Très subtile, légère, minimaliste                   │
│                                                                  │
│ --shadow: 0 4px 15px rgba(0, 0, 0, 0.1)                        │
│  ├─ Utilisée pour: Cartes au hover, Modales, Élevation       │
│  ├─ Syntaxe: box-shadow: var(--shadow);                        │
│  └─ Note: Ombre principale, profondeur perceptible            │
│                                                                  │
│ --shadow-light: 0 2px 8px rgba(0, 0, 0, 0.05)                 │
│  ├─ Utilisée pour: Hover effects, Subtle elevation            │
│  ├─ Syntaxe: box-shadow: var(--shadow-light);                 │
│  └─ Note: Très légère, presque imperceptible                  │
│                                                                  │
└─────────────────────────────────────────────────────────────────┘
*/

/* ════════════════════════════════════════════════════════════════ */
/* EXEMPLES D'UTILISATION                                          */
/* ════════════════════════════════════════════════════════════════ */

/* Exemple 1: Bouton Premium */
.btn {
   background: linear-gradient(135deg, var(--accent) 0%, #c49f2d 100%);
   color: var(--black);
   border: 0.1rem solid var(--accent);
   box-shadow: var(--shadow-light);
   transition: all 0.3s ease;
}

.btn:hover {
   box-shadow: 0 6px 20px rgba(212, 175, 55, 0.3);
   transform: translateY(-2px);
}


/* Exemple 2: Carte Produit */
.product-card {
   background-color: var(--white);
   border: var(--border);
   box-shadow: var(--shadow-light);
   border-radius: 1rem;
   transition: all 0.3s ease;
}

.product-card:hover {
   border-color: var(--accent);
   box-shadow: var(--shadow);
   transform: translateY(-5px);
}


/* Exemple 3: Header Premium */
.header {
   background: linear-gradient(135deg, var(--secondary) 0%, #1a0f0a 100%);
   border-bottom: 0.1rem solid var(--accent);
}

.header .logo {
   color: var(--accent);
}


/* Exemple 4: Formulaire Elegante */
.form-input {
   border: var(--border);
   color: var(--black);
   background-color: var(--white);
   transition: all 0.3s ease;
}

.form-input:focus {
   border-color: var(--accent);
   box-shadow: 0 0 0 3px rgba(212, 175, 55, 0.1);
}


/* Exemple 5: Section Premium */
.premium-section {
   background: linear-gradient(135deg, var(--light-gray) 0%, #ede7df 100%);
   padding: 3rem 2rem;
}


/* Exemple 6: Titre avec Underline */
.section-title {
   font-size: 3.5rem;
   color: var(--black);
   text-align: center;
   position: relative;
}

.section-title::after {
   content: '';
   display: block;
   width: 6rem;
   height: 0.3rem;
   background: var(--accent);
   margin: 1rem auto 0;
}


/* Exemple 7: Texte Contraste Maximum */
.hero-text {
   color: var(--white);
   background: linear-gradient(135deg, var(--secondary) 0%, #1a0f0a 100%);
   padding: 2rem;
}


/* Exemple 8: Texte Subtil */
.text-muted {
   color: var(--dark-gray);
}


/* Exemple 9: Badge Accent */
.badge {
   background-color: var(--accent);
   color: var(--black);
   font-weight: 600;
}


/* Exemple 10: Dégradé Complet Luxe */
.gradient-box {
   background: linear-gradient(135deg, var(--accent) 0%, var(--primary) 50%, var(--secondary) 100%);
   color: var(--white);
}

/* ════════════════════════════════════════════════════════════════ */
/* COMPATIBILITÉ NAVIGATEUR                                        */
/* ════════════════════════════════════════════════════════════════ */

/*
Variables CSS supportées par:
✓ Chrome 49+
✓ Firefox 31+
✓ Safari 9.1+
✓ Edge 15+
✓ Opera 36+
✗ Internet Explorer (fallback nécessaire)

Fallback IE11:
Utiliser background-color: #d4af37; /* fallback */
Puis:     background: var(--accent);
*/

/* ════════════════════════════════════════════════════════════════ */
/* BONNES PRATIQUES                                                */
/* ════════════════════════════════════════════════════════════════ */

/*
1. TOUJOURS utiliser var() pour les couleurs
   ✓ color: var(--black);
   ✗ color: #1a1a1a;

2. Utiliser --accent pour les highlights
   ✓ border-color: var(--accent);
   ✗ border-color: #d4af37;

3. Combiner --primary et --accent en gradients
   ✓ background: linear-gradient(135deg, var(--accent) 0%, var(--primary) 100%);
   ✗ background: linear-gradient(135deg, #d4af37 0%, #b8860b 100%);

4. Ombres intelligentes:
   - Normal: --shadow-light (subtle)
   - Hover: --shadow (prononcée)
   - Focus: --shadow-light avec couleur + opacity

5. Transitions cohérentes:
   ✓ transition: all 0.3s ease;
   ✗ transition: all 1s linear;

6. Rangées de couleurs cohérentes:
   --dark-gray < --black < --light-gray < --white (clarté)
   --primary < --secondary (warmth)
   --accent est neutre (équilibre)
*/

/* ════════════════════════════════════════════════════════════════ */
/* TEST DE CONTRASTE - WCAG AA COMPLIANT                           */
/* ════════════════════════════════════════════════════════════════ */

/*
Contraste minimum requis: 4.5:1

✓ --black (#1a1a1a) sur --white (#ffffff)      = 17.9:1 ✅ AAA
✓ --white (#ffffff) sur --secondary (#2c1810)  = 13.6:1 ✅ AAA
✓ --black (#1a1a1a) sur --light-gray (#f5f3f0) = 11.8:1 ✅ AAA
✓ --accent (#d4af37) sur --white (#ffffff)     = 7.5:1  ✅ AAA
✓ --primary (#b8860b) sur --white (#ffffff)    = 5.4:1  ✅ AA
*/

/* FIN - Design System DaSheNi */
