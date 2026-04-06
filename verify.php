<?php
/**
 * NADRA e-Portal — Age Verification Backend
 * File: verify.php
 *
 * Receives POST data from index.html and calls checkVotingAge()
 * to determine whether the citizen meets the minimum voting age.
 *
 * KEY CONCEPT:
 *   HTML <input name="birth_year">  ──►  PHP $_POST['birth_year']
 *   HTML <input name="full_name">   ──►  PHP $_POST['full_name']
 *   The name="" attribute IS the key in the $_POST array.
 *   One typo anywhere breaks the connection.
 */
 
/* ──────────────────────────────────────────
   FUNCTION: checkVotingAge()
   ─────────────────────────────────────────── */
function checkVotingAge() {
 
    // ── Step 1: Catch the submitted values via $_POST ──────────────
    // The key 'birth_year' MUST match name="birth_year" in index.html exactly.
    $birth_year = (int) $_POST['birth_year'];   // cast to integer for safe maths
    $full_name  = htmlspecialchars(trim($_POST['full_name']));  // sanitise text input
 
    // ── Step 2: Calculate age ──────────────────────────────────────
    $current_year = 2026;
    $age = $current_year - $birth_year;
 
    // ── Step 3: Decision gate ──────────────────────────────────────
    if ($age >= 18) {
 
        // ✅ VERIFIED — echo green result card
        echo '
        <div style="
            font-family: \'Exo 2\', sans-serif;
            background: #0d1a2e;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            padding: 24px;
        ">
            <div style="
                background: #0a1f14;
                border: 1px solid #1a5c35;
                border-radius: 16px;
                max-width: 480px;
                width: 100%;
                padding: 44px 40px;
                box-shadow: 0 0 60px rgba(0,200,83,.2), 0 32px 80px rgba(0,0,0,.6);
                text-align: center;
                position: relative;
                overflow: hidden;
            ">
                <!-- top glow bar -->
                <div style="
                    position: absolute;
                    top: 0; left: 0; right: 0;
                    height: 3px;
                    background: linear-gradient(90deg, transparent, #00c853, #00e5ff, transparent);
                    border-radius: 16px 16px 0 0;
                "></div>
 
                <!-- Shield icon -->
                <div style="
                    font-size: 3.5rem;
                    line-height: 1;
                    margin-bottom: 16px;
                    filter: drop-shadow(0 0 14px #00c853);
                ">✅</div>
 
                <!-- Status label -->
                <div style="
                    font-family: monospace;
                    font-size: .72rem;
                    letter-spacing: 2px;
                    color: #00e5ff;
                    text-transform: uppercase;
                    margin-bottom: 14px;
                    opacity: .8;
                ">VERIFICATION RESULT</div>
 
                <!-- PRIMARY MESSAGE -->
                <h2 style="
                    color: #00c853;
                    font-size: 1.9rem;
                    font-weight: 700;
                    letter-spacing: 1px;
                    margin-bottom: 10px;
                    text-shadow: 0 0 20px rgba(0,200,83,.5);
                ">Verification Successful</h2>
 
                <!-- Citizen info -->
                <p style="color:#c8dff5; font-size:1rem; margin-bottom:6px;">
                    Welcome, <strong style="color:#fff;">' . $full_name . '</strong>
                </p>
                <p style="color:#4a6fa5; font-size:.88rem; margin-bottom:28px; font-family:monospace;">
                    Age: ' . $age . ' years &nbsp;|&nbsp; Birth Year: ' . $birth_year . '
                </p>
 
                <!-- Access strip -->
                <div style="
                    background: rgba(0,200,83,.1);
                    border: 1px solid rgba(0,200,83,.3);
                    border-radius: 8px;
                    padding: 14px 20px;
                    font-family: monospace;
                    font-size: .75rem;
                    color: #00c853;
                    letter-spacing: 1.5px;
                    text-transform: uppercase;
                    margin-bottom: 28px;
                ">
                    ● VOTING ELIGIBILITY CONFIRMED &nbsp;·&nbsp; ACCESS GRANTED
                </div>
 
                <a href="index.html" style="
                    display: inline-block;
                    padding: 12px 32px;
                    background: linear-gradient(135deg, #00897b, #00c853);
                    color: #fff;
                    text-decoration: none;
                    border-radius: 8px;
                    font-weight: 700;
                    font-size: .9rem;
                    letter-spacing: 2px;
                    text-transform: uppercase;
                    box-shadow: 0 4px 20px rgba(0,200,83,.35);
                ">← Return to Portal</a>
 
                <p style="
                    margin-top: 28px;
                    font-family: monospace;
                    font-size: .62rem;
                    color: #1a3a5c;
                    letter-spacing: 1px;
                ">NADRA · NATIONAL DATABASE & REGISTRATION AUTHORITY</p>
            </div>
        </div>';
 
    } else {
 
        // ❌ DENIED — echo red result card
        echo '
        <div style="
            font-family: \'Exo 2\', sans-serif;
            background: #0d1a2e;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            padding: 24px;
        ">
            <div style="
                background: #1f0a0a;
                border: 1px solid #5c1a1a;
                border-radius: 16px;
                max-width: 480px;
                width: 100%;
                padding: 44px 40px;
                box-shadow: 0 0 60px rgba(220,38,38,.18), 0 32px 80px rgba(0,0,0,.6);
                text-align: center;
                position: relative;
                overflow: hidden;
            ">
                <!-- top glow bar -->
                <div style="
                    position: absolute;
                    top: 0; left: 0; right: 0;
                    height: 3px;
                    background: linear-gradient(90deg, transparent, #dc2626, #ff6b6b, transparent);
                    border-radius: 16px 16px 0 0;
                "></div>
 
                <!-- Block icon -->
                <div style="
                    font-size: 3.5rem;
                    line-height: 1;
                    margin-bottom: 16px;
                    filter: drop-shadow(0 0 14px #dc2626);
                ">🚫</div>
 
                <!-- Status label -->
                <div style="
                    font-family: monospace;
                    font-size: .72rem;
                    letter-spacing: 2px;
                    color: #ff6b6b;
                    text-transform: uppercase;
                    margin-bottom: 14px;
                    opacity: .8;
                ">VERIFICATION RESULT</div>
 
                <!-- PRIMARY MESSAGE -->
                <h2 style="
                    color: #dc2626;
                    font-size: 1.9rem;
                    font-weight: 700;
                    letter-spacing: 1px;
                    margin-bottom: 10px;
                    text-shadow: 0 0 20px rgba(220,38,38,.5);
                ">Access Denied: Under 18</h2>
 
                <!-- Citizen info -->
                <p style="color:#c8dff5; font-size:1rem; margin-bottom:6px;">
                    Applicant: <strong style="color:#fff;">' . $full_name . '</strong>
                </p>
                <p style="color:#4a6fa5; font-size:.88rem; margin-bottom:28px; font-family:monospace;">
                    Age: ' . $age . ' years &nbsp;|&nbsp; Birth Year: ' . $birth_year . '
                </p>
 
                <!-- Deny strip -->
                <div style="
                    background: rgba(220,38,38,.1);
                    border: 1px solid rgba(220,38,38,.3);
                    border-radius: 8px;
                    padding: 14px 20px;
                    font-family: monospace;
                    font-size: .75rem;
                    color: #dc2626;
                    letter-spacing: 1.5px;
                    text-transform: uppercase;
                    margin-bottom: 28px;
                ">
                    ● MINIMUM AGE NOT MET &nbsp;·&nbsp; ACCESS BLOCKED
                </div>
 
                <a href="index.html" style="
                    display: inline-block;
                    padding: 12px 32px;
                    background: linear-gradient(135deg, #7f1d1d, #dc2626);
                    color: #fff;
                    text-decoration: none;
                    border-radius: 8px;
                    font-weight: 700;
                    font-size: .9rem;
                    letter-spacing: 2px;
                    text-transform: uppercase;
                    box-shadow: 0 4px 20px rgba(220,38,38,.35);
                ">← Return to Portal</a>
 
                <p style="
                    margin-top: 28px;
                    font-family: monospace;
                    font-size: .62rem;
                    color: #3a1a1a;
                    letter-spacing: 1px;
                ">NADRA · NATIONAL DATABASE & REGISTRATION AUTHORITY</p>
            </div>
        </div>';
    }
}
 
// ── Guard: only run if the form was actually submitted ─────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST'
    && isset($_POST['birth_year'])
    && isset($_POST['full_name'])) {
 
    checkVotingAge();   // ← call the function
 
} else {
    // Direct access without POST data — redirect back to form
    header('Location: index.html');
    exit;
}
?>