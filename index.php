<!doctype html>
<html lang="en" class="h-full">
 <head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>KJCOEMR Events</title>
  <script src="https://cdn.tailwindcss.com/3.4.17"></script>
  <script src="https://cdn.jsdelivr.net/npm/lucide@0.263.0/dist/umd/lucide.min.js"></script>
  <script src="/_sdk/element_sdk.js"></script>
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&amp;family=Space+Mono:wght@400;700&amp;display=swap" rel="stylesheet">
  <style>
html, body { height: 100%; margin: 0; }
* { box-sizing: border-box; }

.app-root {
  font-family: 'Outfit', sans-serif;
  height: 100%;
  width: 100%;
  overflow-y: auto;
  overflow-x: hidden;
  background: linear-gradient(135deg, #ffffff 0%, #f8f5ff 25%, #fef5fa 50%, #f0faff 75%, #ffffff 100%);
  color: #2d1f3d;
}

.app-root {
  background-image: url('./images/bg.png');
  background-size: cover;
  background-position: center;
  background-attachment: fixed;
  /* Remove the old linear-gradient background from here */
}

.hero-bg {
  background: transparent; /* Let the root background show through */
}

/* Add a global glass overlay if you want the text to stay readable everywhere */
section {
  backdrop-filter: blur(2px);
  background: rgba(255, 255, 255, 0.4); 
  margin-bottom: 20px;
  border-radius: 20px;
}
.grid-overlay {
  position: absolute;
  inset: 0;
  background-image:
    linear-gradient(rgba(168, 85, 247, 0.03) 1px, transparent 1px),
    linear-gradient(90deg, rgba(168, 85, 247, 0.03) 1px, transparent 1px);
  background-size: 60px 60px;
  pointer-events: none;
}

.glow-orb {
  position: absolute;
  border-radius: 50%;
  filter: blur(80px);
  opacity: 0.15;
  animation: float 8s ease-in-out infinite;
}

.glow-orb-1 { width: 300px; height: 300px; background: #a855f7; top: 10%; left: 5%; animation-delay: 0s; }
.glow-orb-2 { width: 200px; height: 200px; background: #ec4899; top: 60%; right: 10%; animation-delay: -3s; }
.glow-orb-3 { width: 250px; height: 250px; background: #3b82f6; bottom: 10%; left: 40%; animation-delay: -5s; }

@keyframes float {
  0%, 100% { transform: translateY(0px) scale(1); }
  50% { transform: translateY(-30px) scale(1.05); }
}

@keyframes fadeUp {
  from { opacity: 0; transform: translateY(30px); }
  to { opacity: 1; transform: translateY(0); }
}

@keyframes slideIn {
  from { opacity: 0; transform: translateX(-20px); }
  to { opacity: 1; transform: translateX(0); }
}

.fade-up { animation: fadeUp 0.8s ease-out forwards; opacity: 0; }
.fade-up-d1 { animation-delay: 0.1s; }
.fade-up-d2 { animation-delay: 0.3s; }
.fade-up-d3 { animation-delay: 0.5s; }
.fade-up-d4 { animation-delay: 0.7s; }

.slide-in { animation: slideIn 0.6s ease-out forwards; opacity: 0; }

.badge {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  padding: 6px 16px;
  border-radius: 9999px;
  font-size: 0.8rem;
  font-weight: 500;
  letter-spacing: 0.05em;
  text-transform: uppercase;
  border: 1px solid rgba(168, 92, 246, 0.3);
  background: rgba(168, 85, 247, 0.08);
  color: #7c3aed;
}

.cta-btn {
  display: inline-flex;
  align-items: center;
  gap: 10px;
  padding: 16px 36px;
  font-size: 1.05rem;
  font-weight: 600;
  font-family: 'Outfit', sans-serif;
  border: none;
  border-radius: 14px;
  cursor: pointer;
  transition: all 0.3s ease;
  background: linear-gradient(135deg, #a855f7, #7c3aed);
  color: #fff;
  box-shadow: 0 4px 30px rgba(168, 85, 247, 0.25);
}
.cta-btn:hover {
  transform: translateY(-2px);
  box-shadow: 0 8px 40px rgba(168, 85, 247, 0.4);
  background: linear-gradient(135deg, #c084fc, #9333ea);
}

.secondary-btn {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  padding: 14px 28px;
  font-size: 1rem;
  font-weight: 500;
  font-family: 'Outfit', sans-serif;
  border: 1px solid rgba(168, 85, 247, 0.4);
  border-radius: 14px;
  cursor: pointer;
  background: rgba(255, 255, 255, 0.6);
  color: #7c3aed;
  transition: all 0.3s ease;
}
.secondary-btn:hover {
  background: rgba(168, 85, 247, 0.08);
  border-color: rgba(168, 85, 247, 0.6);
}

.feature-card {
  background: rgba(255, 255, 255, 0.8);
  border: 1px solid rgba(168, 85, 247, 0.15);
  border-radius: 20px;
  padding: 32px 28px;
  transition: all 0.4s ease;
  position: relative;
  overflow: hidden;
}
.feature-card::before {
  content: '';
  position: absolute;
  top: 0; left: 0; right: 0;
  height: 2px;
  background: linear-gradient(90deg, transparent, #a855f7, transparent);
  opacity: 0;
  transition: opacity 0.4s;
}
.feature-card:hover {
  background: rgba(168, 85, 247, 0.04);
  border-color: rgba(168, 85, 247, 0.3);
  transform: translateY(-4px);
  box-shadow: 0 12px 40px rgba(168, 85, 247, 0.15);
}
.feature-card:hover::before { opacity: 1; }

.icon-box {
  width: 52px; height: 52px;
  border-radius: 14px;
  display: flex;
  align-items: center;
  justify-content: center;
  margin-bottom: 20px;
}

.stat-item {
  text-align: center;
  padding: 20px;
}
.stat-number {
  font-family: 'Space Mono', monospace;
  font-size: 2.2rem;
  font-weight: 700;
  background: linear-gradient(135deg, #a855f7, #ec4899);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
}

.event-chip {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  padding: 8px 16px;
  border-radius: 10px;
  font-size: 0.85rem;
  font-weight: 500;
  border: 1px solid rgba(168, 85, 247, 0.2);
  background: rgba(168, 85, 247, 0.06);
  color: #7c3aed;
  transition: all 0.3s;
}
.event-chip:hover { background: rgba(168, 85, 247, 0.12); border-color: rgba(168, 85, 247, 0.4); }

.mono { font-family: 'Space Mono', monospace; }

.section-divider {
  width: 60px; height: 3px;
  background: linear-gradient(90deg, #a855f7, #ec4899);
  border-radius: 2px;
  margin: 0 auto 24px;
}

footer a { color: #a855f7; text-decoration: none; transition: color 0.2s; }
footer a:hover { color: #7c3aed; }

footer { background: rgba(168, 85, 247, 0.03); color: #5a5770; }
</style>
  <style>body { box-sizing: border-box; }</style>
  <script src="/_sdk/data_sdk.js" type="text/javascript"></script>
 </head>
 <body class="h-full">
  <div class="app-root" id="app-root">
   <!-- HERO -->
   <section class="hero-bg relative" style="min-height: 100%; display: flex; flex-direction: column; justify-content: center; align-items: center; padding: 60px 24px;">
    <div class="grid-overlay"></div>
    <div class="glow-orb glow-orb-1"></div>
    <div class="glow-orb glow-orb-2"></div>
    <div class="glow-orb glow-orb-3"></div>
    <div style="position:relative;z-index:1;max-width:800px;text-align:center;">
     <div class="fade-up fade-up-d1">
      <span class="badge"><i data-lucide="sparkles" style="width:14px;height:14px;"></i> College Event Platform</span>
     </div>
     <h1 id="hero-title" class="fade-up fade-up-d2" style="font-size:clamp(2.4rem,6vw,4.2rem);font-weight:800;line-height:1.1;margin:28px 0 20px;background:linear-gradient(135deg,#7c3aed 0%,#ec4899 50%,#f97316 100%);-webkit-background-clip:text;-webkit-text-fill-color:transparent;">KJCOEMR Events</h1>
     <p id="hero-subtitle" class="fade-up fade-up-d3" style="font-size:clamp(1rem,2.5vw,1.25rem);color:#6b5b95;max-width:580px;margin:0 auto 40px;line-height:1.7;">Your gateway to campus life — discover, register, and participate in exciting college events all in one place.</p>
     <div class="fade-up fade-up-d4" style="display:flex;gap:16px;justify-content:center;flex-wrap:wrap;">
      <a href="home.html" style="text-decoration:none;"><button id="cta-btn" class="cta-btn">Get Started<i data-lucide="arrow-right" style="width:18px;height:18px;"></i></button></a> <button class="secondary-btn" onclick="document.getElementById('stats-section').scrollIntoView({behavior:'smooth'})"><i data-lucide="info" style="width:18px;height:18px;"></i>Learn More</button>
     </div><!-- Event type chips -->
     <div class="fade-up" style="animation-delay:0.9s;margin-top:48px;display:flex;gap:10px;justify-content:center;flex-wrap:wrap;">
      <span class="event-chip">🎭 Cultural</span> <span class="event-chip">💻 Technical</span> <span class="event-chip">🏅 Sports</span> <span class="event-chip">🎨 Art &amp; Design</span> <span class="event-chip">🎤 Workshops</span>
     </div>
    </div>
   </section><!-- STATS -->
   <section id="stats-section" style="padding:80px 24px;background:rgba(168,85,247,0.04);">
    <div style="max-width:900px;margin:0 auto;display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:16px;">
     <div class="stat-item slide-in" style="animation-delay:0.1s;">
      <div class="stat-number">
       50+
      </div>
      <div style="color:#6b5b95;font-size:0.9rem;margin-top:4px;">
       Events Yearly
      </div>
     </div>
     <div class="stat-item slide-in" style="animation-delay:0.2s;">
      <div class="stat-number">
       3K+
      </div>
      <div style="color:#6b5b95;font-size:0.9rem;margin-top:4px;">
       Active Students
      </div>
     </div>
     <div class="stat-item slide-in" style="animation-delay:0.3s;">
      <div class="stat-number">
       20+
      </div>
      <div style="color:#6b5b95;font-size:0.9rem;margin-top:4px;">
       Departments
      </div>
     </div>
     <div class="stat-item slide-in" style="animation-delay:0.4s;">
      <div class="stat-number">
       100%
      </div>
      <div style="color:#6b5b95;font-size:0.9rem;margin-top:4px;">
       Digital Process
      </div>
     </div>
    </div>
   </section><!-- FEATURES -->
   <section id="features-section" style="padding:80px 24px;background:linear-gradient(135deg, #ffffff 0%, #faf8ff 50%, #fef8fa 100%);">
    <div style="max-width:1000px;margin:0 auto;">
     <div style="text-align:center;margin-bottom:56px;">
      <p class="mono" style="color:#a855f7;font-size:0.85rem;letter-spacing:0.1em;text-transform:uppercase;margin-bottom:12px;">What We Offer</p>
      <div class="section-divider"></div>
      <h2 style="font-size:clamp(1.6rem,4vw,2.4rem);font-weight:700;margin-bottom:16px;color:#2d1f3d;">Everything You Need</h2>
      <p style="color:#6b5b95;max-width:500px;margin:0 auto;">Streamlined event management for students and administrators of KJCOEMR.</p>
     </div>
     <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:24px;">
      <div class="feature-card">
       <div class="icon-box" style="background:rgba(168,85,247,0.1);">
        <i data-lucide="calendar-check" style="width:24px;height:24px;color:#a855f7;"></i>
       </div>
       <h3 style="font-size:1.15rem;font-weight:600;margin-bottom:10px;color:#2d1f3d;">Easy Registration</h3>
       <p style="color:#6b5b95;font-size:0.92rem;line-height:1.6;">Sign up for events with one click. Get instant confirmations and QR-coded entry passes.</p>
      </div>
      <div class="feature-card">
       <div class="icon-box" style="background:rgba(236,72,153,0.1);">
        <i data-lucide="layout-dashboard" style="width:24px;height:24px;color:#ec4899;"></i>
       </div>
       <h3 style="font-size:1.15rem;font-weight:600;margin-bottom:10px;color:#2d1f3d;">Admin Dashboard</h3>
       <p style="color:#6b5b95;font-size:0.92rem;line-height:1.6;">Organizers can create, manage, and track events with real-time analytics and attendance.</p>
      </div>
      <div class="feature-card">
       <div class="icon-box" style="background:rgba(59,130,246,0.1);">
        <i data-lucide="bell-ring" style="width:24px;height:24px;color:#3b82f6;"></i>
       </div>
       <h3 style="font-size:1.15rem;font-weight:600;margin-bottom:10px;color:#2d1f3d;">Live Notifications</h3>
       <p style="color:#6b5b95;font-size:0.92rem;line-height:1.6;">Stay updated with reminders, schedule changes, and announcements in real time.</p>
      </div>
     </div>
    </div>
   </section><!-- FOOTER -->
   <footer style="padding:40px 24px;border-top:1px solid rgba(168,85,247,0.1);text-align:center;">
    <p style="color:#8a7a9e;font-size:0.85rem;">© 2025 KJCOEMR Events Platform · Built for students, by students</p>
   </footer>
  </div>
  <script>
lucide.createIcons();

const defaultConfig = {
  hero_title: 'KJCOEMR Events',
  hero_subtitle: 'Your gateway to campus life — discover, register, and participate in exciting college events all in one place.',
  cta_text: 'Get Started',
  background_color: '#ffffff',
  accent_color: '#a855f7',
  text_color: '#2d1f3d',
  font_family: 'Outfit',
  font_size: 16
};

function applyConfig(config) {
  const c = { ...defaultConfig, ...config };
  document.getElementById('hero-title').textContent = c.hero_title;
  document.getElementById('hero-subtitle').textContent = c.hero_subtitle;
  document.getElementById('cta-btn').innerHTML = c.cta_text + ' <i data-lucide="arrow-right" style="width:18px;height:18px;"></i>';
  lucide.createIcons();

  const root = document.getElementById('app-root');
  root.style.background = c.background_color;
  root.style.color = c.text_color;
  root.style.fontFamily = `${c.font_family}, Outfit, sans-serif`;
  root.style.fontSize = c.font_size + 'px';
}

window.elementSdk.init({
  defaultConfig,
  onConfigChange: async (config) => applyConfig(config),
  mapToCapabilities: (config) => ({
    recolorables: [
      { get: () => config.background_color || defaultConfig.background_color, set: (v) => { config.background_color = v; window.elementSdk.setConfig({ background_color: v }); } },
      { get: () => config.accent_color || defaultConfig.accent_color, set: (v) => { config.accent_color = v; window.elementSdk.setConfig({ accent_color: v }); } },
      { get: () => config.text_color || defaultConfig.text_color, set: (v) => { config.text_color = v; window.elementSdk.setConfig({ text_color: v }); } }
    ],
    borderables: [],
    fontEditable: {
      get: () => config.font_family || defaultConfig.font_family,
      set: (v) => { config.font_family = v; window.elementSdk.setConfig({ font_family: v }); }
    },
    fontSizeable: {
      get: () => config.font_size || defaultConfig.font_size,
      set: (v) => { config.font_size = v; window.elementSdk.setConfig({ font_size: v }); }
    }
  }),
  mapToEditPanelValues: (config) => new Map([
    ['hero_title', config.hero_title || defaultConfig.hero_title],
    ['hero_subtitle', config.hero_subtitle || defaultConfig.hero_subtitle],
    ['cta_text', config.cta_text || defaultConfig.cta_text]
  ])
});
</script>
 <script>(function(){function c(){var b=a.contentDocument||a.contentWindow.document;if(b){var d=b.createElement('script');d.innerHTML="window.__CF$cv$params={r:'9ef2119dd19d89e2',t:'MTc3NjY2NjI5Ni4wMDAwMDA='};var a=document.createElement('script');a.nonce='';a.src='/cdn-cgi/challenge-platform/scripts/jsd/main.js';document.getElementsByTagName('head')[0].appendChild(a);";b.getElementsByTagName('head')[0].appendChild(d)}}if(document.body){var a=document.createElement('iframe');a.height=1;a.width=1;a.style.position='absolute';a.style.top=0;a.style.left=0;a.style.border='none';a.style.visibility='hidden';document.body.appendChild(a);if('loading'!==document.readyState)c();else if(window.addEventListener)document.addEventListener('DOMContentLoaded',c);else{var e=document.onreadystatechange||function(){};document.onreadystatechange=function(b){e(b);'loading'!==document.readyState&&(document.onreadystatechange=e,c())}}}})();</script></body>
</html>