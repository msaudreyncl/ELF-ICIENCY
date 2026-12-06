<?php
declare(strict_types=1);
?><!doctype html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>ELF-iciency Test</title>
  <meta name="description" content="The festive wire-loop arcade challenge.">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link
    href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap"
    rel="stylesheet">
  <link rel="stylesheet" href="styles.css">
  <link rel="stylesheet" href="enhancements.css">
</head>

<body>
  <div class="snow" aria-hidden="true"></div>
  <main class="app-shell">
    <header class="topbar">
      <a class="brand" href="#home"><span class="brand-mark">✦</span><span>ELF<span
            class="brand-dash">-</span>iciency</span></a>
      <div class="topbar-actions"><span class="status-pill"><span class="status-dot"></span> <span
            id="boothStatus">BOOTH ONLINE</span></span><button class="icon-button" id="soundToggle"
          aria-label="Toggle sound">♬</button><button class="icon-button" id="facilitatorBtn"
          aria-label="Open facilitator controls">⚙</button></div>
    </header>

    <section id="home" class="screen active-screen">
      <div class="hero-grid">
        <div class="hero-copy">
          <p class="eyebrow"><span class="eyebrow-star">✦</span> NORTH POLE TRAINING PROGRAM</p>
          <h1>Can you<br><em>keep your cool?</em></h1>
          <p class="hero-subtitle">Guide the ring. Dodge the wire.<br>Become the fastest elf in the workshop.</p><button
            class="primary-button" id="registerBtn">REGISTER TO PLAY <span>↗</span></button>
          <p class="microcopy"><span>◎</span> 2 attempts per player &nbsp;·&nbsp; 90 second time limit</p>
        </div>
        <div class="hero-art" aria-label="Decorative wire loop illustration">
          <div class="glow-orb"></div>
          <div class="ornament ornament-one">✦</div>
          <div class="ornament ornament-two">✧</div><svg class="wire-art" viewBox="0 0 540 360">
            <path class="wire-shadow" d="M44 249 C82 82 172 70 195 175 S299 312 338 166 S419 51 497 109" />
            <path class="wire-line" d="M44 249 C82 82 172 70 195 175 S299 312 338 166 S419 51 497 109" />
            <circle class="start-dot" cx="44" cy="249" r="9" />
            <circle class="finish-dot" cx="497" cy="109" r="9" /><text x="27" y="287">START</text><text x="466"
              y="82">FINISH</text>
          </svg>
          <div class="ring-illustration"><span></span></div>
          <div class="hero-sticker"><strong>2</strong><span>ATTEMPTS<br>TO WIN</span></div>
        </div>
      </div>
      <div class="home-lower">
        <div class="feature-row">
          <div class="feature"><span class="feature-icon">◷</span>
            <div><strong>LIVE TIMER</strong><small>Every second counts</small></div>
          </div>
          <div class="feature"><span class="feature-icon">♢</span>
            <div><strong>REAL CONTACTS</strong><small>Don't touch the wire</small></div>
          </div>
          <div class="feature"><span class="feature-icon">♛</span>
            <div><strong>WIN A PRIZE</strong><small>Beat the clock</small></div>
          </div>
        </div><button class="leaderboard-link" id="leaderboardBtn">VIEW LEADERBOARD <span>→</span></button>
      </div>
    </section>

    <section id="register" class="screen">
      <div class="center-card narrow-card"><span class="section-kicker">STEP 01 / PLAYER REGISTRATION</span>
        <h2>What should we<br>call you, elf?</h2>
        <p class="muted">Choose a display name. Your full details can be saved after both attempts.</p><label
          class="input-label" for="playerName">YOUR ELF NAME</label><input id="playerName" maxlength="18"
          placeholder="e.g. Holly Jolly" autocomplete="off">
        <div class="form-actions"><button class="ghost-button back-home">BACK</button><button class="primary-button"
            id="savePlayerBtn">LET'S GO <span>↗</span></button></div>
      </div>
    </section>

    <section id="ready" class="screen">
      <div class="center-card ready-card"><span class="section-kicker">PLAYER READY</span>
        <div class="player-badge"><span id="playerNumber">DSP-10000</span></div>
        <h2>Welcome, <span id="playerGreeting">elf</span>.</h2>
        <p class="muted">Your mission: guide the ring from start to finish without touching the wire.</p>
        <div class="attempt-label">ATTEMPT <strong id="attemptNumber">1</strong> OF 2 <span class="attempt-dot"></span>
          <span id="livesRemaining">2 LIVES REMAINING</span></div>
        <div class="ready-instruction"><span class="ready-light"></span>
          <div><strong>RETURN THE RING TO START</strong><small>Hold the ring in the starting zone before pressing
              ready</small></div>
        </div><button class="primary-button wide" id="readyBtn">I'M READY <span>↗</span></button><button
          class="text-button back-home">CANCEL</button>
      </div>
    </section>

    <section id="countdown" class="screen">
      <div class="countdown-content"><span class="section-kicker">ATTEMPT <span id="countdownAttempt">1</span> / GET
          SET, <span id="countdownName">ELF</span></span>
        <div class="countdown-number" id="countdownNumber">3</div>
        <p class="countdown-caption">Keep the ring steady...</p>
      </div>
    </section>

    <section id="active" class="screen">
      <div class="game-header">
        <div><span class="section-kicker">LIVE RUN / <span id="activePlayer">P-001 / PLAYER</span></span>
          <h2>Stay in the lane.</h2>
          <div class="active-attempt">ATTEMPT <strong id="activeAttempt">1</strong> OF 2</div>
        </div><button class="abort-button" id="abortBtn">ABORT RUN</button>
      </div>
      <div class="game-board">
        <div class="timer-panel"><span class="panel-label">TIME ELAPSED</span>
          <div class="timer" id="timer">00:00.0</div>
          <div class="time-bar"><span id="timeBarFill"></span></div>
          <div class="timer-meta"><span>LIMIT <strong>01:30</strong></span><span>MODE <strong>SIMULATION</strong></span>
          </div>
        </div>
        <div class="stats-grid">
          <div class="stat-card"><span class="panel-label">CONTACTS</span><strong id="contacts">0</strong><small>−5 sec
              each</small></div>
          <div class="stat-card"><span class="panel-label">PENALTY</span><strong
              id="penalty">+00:00.0</strong><small>added to final time</small></div>
          <div class="stat-card"><span class="panel-label">ADJUSTED TIME</span><strong
              id="adjustedTime">00:00.0</strong><small>official score</small></div>
          <div class="stat-card"><span class="panel-label">REMAINING</span><strong id="remainingTime">01:30.0</strong><small>time left</small></div>
        </div>
      </div>
      <div class="course-control">
        <div class="course-track">
          <div class="track-line"></div>
          <div class="track-start"></div>
          <div class="track-finish"></div>
          <div class="track-ring" id="trackRing"></div>
        </div>
        <div class="course-copy"><strong>FACILITATOR CONTROLS</strong><span>Record only validated buzzer / LED
            contacts</span></div>
        <div class="control-buttons"><button id="contactBtn" class="control-button danger">TOUCH WIRE
            <span>⚡</span></button><button id="undoContactBtn" class="control-button undo">UNDO LAST
            <span>↶</span></button><button id="finishBtn" class="control-button success">CROSS FINISH
            <span>↗</span></button></div>
      </div>
    </section>

    <section id="attempt-results" class="screen">
      <div class="results-layout">
        <div class="result-hero"><span class="section-kicker">RUN COMPLETE / <span
              id="resultPlayer">PLAYER</span></span>
          <div class="result-medal">✦</div>
          <h2>Nice work,<br><em>speedy elf.</em></h2>
          <p class="muted" id="attemptResultCopy">Your first attempt has been recorded. You still have one life
            remaining!</p>
        </div>
        <div class="result-card">
          <div class="result-time"><span>ADJUSTED TIME</span><strong id="resultTime">00:42.0</strong><b
              id="resultTier">PRIZE ELIGIBLE</b></div>
          <div class="result-details">
            <div><span>RAW TIME</span><strong id="resultRaw">00:37.0</strong></div>
            <div><span>CONTACTS</span><strong id="resultContacts">1</strong></div>
            <div><span>PENALTY</span><strong id="resultPenalty">+00:05.0</strong></div>
          </div>
          <div class="life-callout" id="lifeCallout">♥ 1 LIFE REMAINING</div><button class="primary-button wide"
            id="nextAttemptBtn">PLAY SECOND ATTEMPT <span>↗</span></button><button class="text-button"
            id="skipAttemptBtn">SKIP SECOND ATTEMPT</button>
        </div>
      </div>
    </section>

    <section id="final-results" class="screen">
      <div class="final-layout">
        <div class="result-hero"><span class="section-kicker">TRAINING COMPLETE / <span
              id="finalPlayer">PLAYER</span></span>
          <div class="result-medal">✦</div>
          <h2>You've completed<br>the <em>ELF-iciency Test!</em></h2>
          <p class="muted">2 OF 2 ATTEMPTS COMPLETED</p>
        </div>
        <div class="final-card">
          <div class="attempt-summary" id="attemptSummary"></div>
          <div class="official-best"><span>BEST ADJUSTED TIME</span><strong id="bestTime">—</strong><b
              id="bestPrize">PRIZE ELIGIBLE</b></div>
          <div class="rank-preview">POTENTIAL LEADERBOARD RANK <strong id="resultRank">#2</strong></div><button
            class="primary-button wide" id="saveDetailsBtn">SAVE MY PLAYER DETAILS <span>↗</span></button>
          <p class="form-note">Complete your information to finalize your leaderboard entry and prize eligibility.</p>
        </div>
      </div>
    </section>

    <section id="details" class="screen">
      <div class="center-card details-card"><span class="section-kicker">FINAL STEP / PLAYER INFORMATION</span>
        <h2>Make it<br><em>official.</em></h2>
        <p class="muted">Save your details to secure your place on the leaderboard and allow us to contact you if you
          win.</p>
        <div class="identity-strip"><span>PLAYER NUMBER <strong id="detailsNumber">DSP-10000</strong></span><span>DISPLAY
            NAME <strong id="detailsDisplayName">PLAYER</strong></span></div>
        <div class="details-form"><label>FULL NAME<input id="fullName"
              placeholder="Your full name"></label><label>PROGRAM<input id="program"
              placeholder="e.g. BS Information Technology"></label><label>YEAR AND SECTION<input id="yearSection"
              placeholder="e.g. 2-4"></label><label>GCASH NUMBER<input id="gcashNumber" placeholder="09XX XXX XXXX"
              inputmode="tel"></label><label>GCASH ACCOUNT NAME<input id="gcashName"
              placeholder="Account holder name"></label></div><label class="consent"><input type="checkbox"
            id="consent"> <span>I agree to the collection of my information for competition records and prize
            distribution.</span></label><button class="primary-button wide" id="finalizeBtn">FINALIZE PLAYER RECORD
          <span>↗</span></button>
      </div>
    </section>

    <section id="leaderboard" class="screen">
      <div class="board-header">
        <div><span class="section-kicker">WORKSHOP RECORDS / OFFICIAL</span>
          <h2>Hall of Elves</h2>
          <p class="muted">Who will become the fastest elf?</p>
        </div><button class="ghost-button back-home">BACK HOME</button>
      </div>
      <div class="podium" id="podium"></div>
      <div class="leaderboard-table" id="leaderboardTable"></div>
      <p class="board-note"><span>◎</span> Best adjusted time wins. Contacts add 5 seconds. Personal information is
        private.</p><div class="competition-controls"><button class="primary-button" id="closeCompetitionBtn">CLOSE COMPETITION</button><button class="ghost-button" id="reopenCompetitionBtn" hidden>REOPEN COMPETITION</button></div>
    </section>

    <section id="facilitator" class="screen">
      <div class="board-header">
        <div><span class="section-kicker">BOOTH CONTROL / DEV TOOLS</span>
          <h2>Facilitator panel</h2>
          <p class="muted">Manage player records and prize claims.</p>
        </div><button class="ghost-button back-home">CLOSE</button>
      </div>
      <div class="facilitator-tabs"><button class="admin-tab active" data-panel="records">PLAYER RECORDS</button><button
          class="admin-tab" data-panel="settings">GAME SETTINGS</button></div>
      <div class="admin-panel" id="records">
        <div class="admin-card wide-admin">
          <div class="admin-heading">
            <div><span class="panel-label">PLAYER RECORDS</span><strong>Participant overview</strong></div><div class="admin-actions"><input id="recordSearch" placeholder="Search records"><select id="claimFilter"><option value="ALL">All claims</option><option value="UNCLAIMED">Unclaimed</option><option value="CLAIMED">Claimed</option></select><button
              class="ghost-button" id="exportBtn">EXPORT RECORDS</button></div>
          </div>
          <div class="admin-table" id="adminTable">
            <div class="admin-row admin-head"><span>PLAYER NUMBER</span><span>FULL NAME</span><span>DISPLAY NAME</span><span>PROGRAM</span><span>YEAR / SECTION</span><span>GCASH NUMBER</span><span>GCASH ACCOUNT</span><span>ATTEMPTS USED</span><span>FIRST RESULT</span><span>SECOND RESULT</span><span>BEST ADJUSTED TIME</span><span>PRIZE LABEL</span><span>PRIZE CLAIMED</span><span>CLAIM DATE / TIME</span></div>
          </div>
        </div>
      </div>
      <div class="admin-panel hidden" id="settings">
        <div class="admin-card wide-admin"><span class="panel-label">GAME CONSTANTS</span><strong>Simulation
            settings</strong>
          <div class="constant"><span>Attempts per player</span><b>2</b></div>
          <div class="constant"><span>Time limit</span><b>90 seconds</b></div>
          <div class="constant"><span>Contact penalty</span><b>5 seconds</b></div>
          <div class="constant"><span>Prize qualification</span><b>Completed: Prize Eligible · Timed out: Participation Prize</b></div>
        </div>
      </div>

    </section>
  </main>
  <div class="toast" id="toast" role="status"></div><div class="champion-modal" id="championModal" hidden><div class="champion-card"><div class="champion-confetti">✦ ✧ ✦ ✧ ✦</div><div class="champion-trophy">🏆</div><h2>CONGRATULATIONS!</h2><strong id="championName"></strong><p>THE ELF-ICIENCY GRAND CHAMPION</p><div class="champion-stats"><span>BEST ADJUSTED TIME <b id="championTime"></b></span><span>WIRE CONTACTS <b id="championContacts"></b></span><span>RANK <b>#1</b></span></div><button class="primary-button" id="closeChampionModal">CONTINUE</button></div></div>
  <script src="app.js"></script>
  <script>(()=>{const b=document.getElementById('closeCompetitionBtn'),reopen=document.getElementById('reopenCompetitionBtn'),m=document.getElementById('championModal'),nameEl=document.getElementById('championName'),timeEl=document.getElementById('championTime'),contactsEl=document.getElementById('championContacts'),closeEl=document.getElementById('closeChampionModal'),setOpen=()=>{b.disabled=false;b.hidden=false;b.textContent='CLOSE COMPETITION';reopen.hidden=true},show=w=>{if(!w||w.status!=='CLOSED')return setOpen();nameEl.textContent=w.display_name||'—';timeEl.textContent=formatTime(w.winner_best_ms);contactsEl.textContent=w.winner_contacts??'—';b.disabled=true;b.hidden=true;reopen.hidden=false};b.onclick=async()=>{if(!confirm('Close the competition and finalize the current Top 1 as Grand Champion?'))return;const r=await api('competition/close.php',{method:'POST'});if(!r.ok)return toast(r.error);show(r.data);m.hidden=false};reopen.onclick=async()=>{if(!confirm('Reopen the competition? Existing participant records, attempts, scores, claims, and rankings will remain unchanged.'))return;const r=await api('competition/reopen.php',{method:'POST'});if(!r.ok)return toast(r.error);setOpen();toast('Competition reopened. Existing records were preserved.')};closeEl.onclick=()=>m.hidden=true;api('competition/close.php').then(r=>{if(r.ok)show(r.data)})})();</script>
</body>

</html>
