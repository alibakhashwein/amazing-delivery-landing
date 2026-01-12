<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
<style>
  :root {
    --mx-wa-green: #25d366;
  }

  .mx-wa-launcher {
    position: fixed;
    bottom: 25px;
    right: 25px;
    z-index: 999999999;
    display: flex;
    align-items: center;
    gap: 10px;
    cursor: pointer;
  }

  .mx-wa-launcher .mx-wa-text {
    /*background-color: #ffffff;*/
    border-radius: 6px;
    color: #333;
    font-size: 13px;
    letter-spacing: -0.02em;
    line-height: 1.5;
    margin-right: 10px;
    padding: 10px 14px;
    position: absolute;
    right: 100%;
    top: 50%;
    transform: translateY(-50%) scale(1);
    transition: transform 0.3s ease, opacity 0.3s ease;
    width: max-content;
    max-width: 220px;
    opacity: 1;
    white-space: nowrap;
    z-index: 99;
  }

  .mx-wa-launcher .mx-wa-text::after {
    content: '';
    position: absolute;
    top: 50%;
    left: 100%;
    /*margin-top: -6px;*/
    /*border-width: 6px;*/
    /*border-style: solid;*/
    /*border-color: transparent transparent transparent #ffffff;*/
  }

  .mx-wa-launcher .mx-wa-text.hide {
    transform: translateY(10px) scale(0.95);
    opacity: 0;
    pointer-events: none;
  }

  .mx-wa-launcher .mx-wa-circle {
    background-color: var(--mx-wa-green);
    color: white;
    border-radius: 50%;
    width: 55px;
    height: 55px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 26px;
    transition: transform 0.4s ease;
    position: relative;
    overflow: hidden;
  }

  .mx-wa-circle.rotate {
    transform: rotate(180deg);
  }

  .mx-wa-circle i {
    position: absolute;
    opacity: 1;
    transition: opacity 0.4s ease;
  }

  .mx-wa-circle i.hidden {
    opacity: 0;
  }

  .mx-wa-box {
    position: fixed;
    bottom: 100px;
    right: 25px;
    width: 350px;
    max-width: 90vw;
    background: white;
    border-radius: 15px;
    box-shadow: 0 12px 24px rgba(0,0,0,0.15);
    overflow: hidden;
    display: none;
    flex-direction: column;
    z-index: 999;
  }

  .mx-wa-box.opening {
    animation: mx-wa-slideIn 0.4s ease forwards;
  }

  .mx-wa-box.closing {
    animation: mx-wa-slideOut 0.4s ease forwards;
  }

  @keyframes mx-wa-slideIn {
    from { opacity: 0; transform: translateY(30px); }
    to { opacity: 1; transform: translateY(0); }
  }

  @keyframes mx-wa-slideOut {
    from { opacity: 1; transform: translateY(0); }
    to { opacity: 0; transform: translateY(30px); }
  }

  .mx-wa-box .mx-wa-header {
    background: var(--mx-wa-green);
    color: white;
    padding: 15px;
    font-weight: 500;
    font-size: 15px;
    border-top-left-radius: 15px;
    border-top-right-radius: 15px;
  }

  .mx-wa-box .mx-wa-header small {
    font-weight: normal;
    font-size: 13px;
    display: block;
    margin-top: 5px;
  }

  .mx-wa-box .mx-wa-body {
    padding: 15px;
    padding-bottom: 0px;
  }

  .mx-wa-agent {
    display: flex;
    align-items: center;
    padding: 10px !important;
    border-left: 4px solid var(--mx-wa-green);
    background: #fff;
    border-radius: 10px;
    margin-bottom: 12px;
    box-shadow: 0 1px 4px rgba(0,0,0,0.05);
    text-decoration: none;
    color: inherit;
    opacity: 0;
    transform: translateY(20px);
    animation: mx-wa-fadeUp 0.5s ease forwards;
  }

  .mx-wa-agent.offline {
    border-left: 4px solid #ccc;
  }

  .mx-wa-agent:hover {
    background: #f8f8f8;
  }

  .mx-wa-agent img {
    width: 45px;
    height: 45px;
    border-radius: 50%;
    margin-right: 12px;
  }

  .mx-wa-agent .mx-wa-info {
    flex-grow: 1;
  }

  .mx-wa-agent .mx-wa-name {
    font-weight: 600;
    font-size: 14px;
    line-height: 1.4;
    color: black;
  }

  .mx-wa-agent .mx-wa-role {
    font-size: 12px;
    color: #666;
    line-height: 1.4;
  }

  .mx-wa-agent .mx-wa-status {
    font-size: 11px;
    color: orange;
    line-height: 1.4;
  }

  .mx-wa-agent .mx-wa-icon {
    font-size: 20px;
    color: var(--mx-wa-green);
  }

  .mx-wa-agent.offline .mx-wa-icon {
    color: #bbb;
  }

  @keyframes mx-wa-fadeUp {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
  }

  @media (max-width: 480px) {
    .mx-wa-launcher .mx-wa-text {
      font-size: 12px;
    }
    .mx-wa-agent .mx-wa-role,
    .mx-wa-agent .mx-wa-status {
      /* font-size: 11px; */
    }
  }
</style>

<!-- Launcher -->
<div class="mx-wa-launcher" onclick="mxWaToggleBox()">
  <div class="mx-wa-text" id="mx-wa-chatText"></div>
  <div class="mx-wa-circle" id="mx-wa-chatIcon">
    <i class="bi bi-whatsapp" id="mx-wa-waIcon"></i>
    <i class="bi bi-x hidden" id="mx-wa-xIcon"></i>
  </div>
</div>

<!-- Chat Box -->
<div class="mx-wa-box" id="mx-wa-box">
  <div class="mx-wa-header d-flex align-items-start gap-2">
    <div>
      <div style="line-height: 1.4;">Start a Conversation</div>
      <small style="line-height: 1.4;">Hi! Click one of our members below to chat on <strong>WhatsApp</strong> ;)</small>
    </div>
  </div>

  <div class="mx-wa-body">
    <div class="mb-2 text-muted" style="font-size: 12px; color: #181818;">
      The team typically replies in a few minutes.
    </div>

    <a class='mx-wa-agent' href='https://api.whatsapp.com/send?phone=254784112181' target="_blank">
        <img src='https://ik.imagekit.io/iulfb3bjm/fev-del.png' alt='Amazing Delivery'>
        <div class='mx-wa-info'>
          <div class='mx-wa-name'>Amazing Delivery</div>
          <div class='mx-wa-role'>Office</div>
          <!-- online -->
        </div>
        <i class='bi bi-whatsapp mx-wa-icon'></i>
      </a>

  </div>

 <div class="powered-tooltip-wrap text-center text-muted py-2">
    <a href="https://mobilexsolutions.com" target="_blank" class="logo-tool-tip">
      <img src="https://ik.imagekit.io/Mobilexsolutions/mamadiwani/mobilex.jpg" alt="Mobilexsolutions" class="powered-logo">
      <div class="powered-tooltip">Powered by Mobilexsolutions</div>
    </a>
  </div>

<style>
  .logo-tool-tip {
    position: relative;
    display: inline-block;
    cursor: pointer;
    text-decoration: none;
  }
  .powered-logo {
    width: 18px;
    height: 18px;
    transition: transform 0.2s ease;
  }
  .logo-tool-tip:hover .powered-logo {
    transform: scale(1.1);
  }
  .powered-tooltip {
    position: absolute;
    bottom: 120%;
    left: 50%;
    transform: translateX(-50%);
    background: rgba(0, 0, 0, 0.85);
    color: #fff;
    padding: 6px 10px;
    font-size: 12.5px;
    border-radius: 6px;
    white-space: nowrap;
    box-shadow: 0 4px 12px rgba(0,0,0,0.2);
    opacity: 0;
    visibility: hidden;
    transition: opacity 0.3s ease, transform 0.3s ease;
    z-index: 9999;
  }
  .powered-tooltip::after {
    content: "";
    position: absolute;
    top: 100%;
    left: 50%;
    margin-left: -6px;
    border-width: 6px;
    border-style: solid;
    border-color: rgba(0, 0, 0, 0.85) transparent transparent transparent;
  }
  .logo-tool-tip:hover .powered-tooltip {
    opacity: 1;
    visibility: visible;
    transform: translateX(-50%) translateY(-4px);
  }
</style>
</div>

<script>
  let mxWaIsOpen = false;

  function mxWaToggleBox() {
    const box = document.getElementById("mx-wa-box");
    const chatText = document.getElementById("mx-wa-chatText");
    const chatIcon = document.getElementById("mx-wa-chatIcon");
    const waIcon = document.getElementById("mx-wa-waIcon");
    const xIcon = document.getElementById("mx-wa-xIcon");
    const agents = document.querySelectorAll(".mx-wa-agent");

    if (mxWaIsOpen) {
      box.classList.remove("opening");
      box.classList.add("closing");

      setTimeout(() => {
        box.style.display = "none";
        box.classList.remove("closing");
      }, 400);

      chatText.classList.remove("hide");
      chatIcon.classList.remove("rotate");
      xIcon.classList.add("hidden");
      setTimeout(() => {
        waIcon.classList.remove("hidden");
      }, 150);
    } else {
      box.style.display = "flex";
      box.classList.add("opening");

      chatText.classList.add("hide");
      chatIcon.classList.add("rotate");
      waIcon.classList.add("hidden");
      setTimeout(() => {
        xIcon.classList.remove("hidden");
      }, 150);

      agents.forEach((agent, i) => {
        agent.style.animation = "none";
        agent.offsetHeight;
        agent.style.animation = `mx-wa-fadeUp 0.5s ease ${i * 0.2}s forwards`;
      });
    }

    mxWaIsOpen = !mxWaIsOpen;
  }
</script>

<!-- alerter -->
<style>
	#custom-alert {
		position: fixed;
		top: 20px;
		right: 20px;
		background: #f44336;
		color: white;
		padding: 15px 20px;
		border-radius: 8px;
		box-shadow: 0 4px 8px rgba(0,0,0,0.3);
		font-family: Arial, sans-serif;
		z-index: 9999;
		display: none;
		animation: fadeInOut 3s ease-in-out;
	}

	@keyframes fadeInOut {
		0% { opacity: 0; transform: translateY(-10px); }
		10% { opacity: 1; transform: translateY(0); }
		90% { opacity: 1; }
		100% { opacity: 0; transform: translateY(-10px); }
	}
</style>

<div id="custom-alert">This action is not required.</div>

<script>
	let inspectAttemptCount = 0;

	function showCustomAlert(message) {
		const alertBox = document.getElementById('custom-alert');
		alertBox.textContent = message;
		alertBox.style.display = 'block';

		setTimeout(() => {
			alertBox.style.display = 'none';
		}, 3000);
	}

	function handleInspectAttempt(e) {
		inspectAttemptCount++;
		if (inspectAttemptCount >= 3) {
			showCustomAlert("This action is not required.");
		}
		e.preventDefault();
	}

	document.addEventListener('contextmenu', handleInspectAttempt);

	document.addEventListener('keydown', function (e) {
		const blockedKeys =
			e.key === 'F12' ||
			(e.ctrlKey && e.key.toLowerCase() === 'u') ||
			(e.ctrlKey && e.key.toLowerCase() === 's') ||
			(e.ctrlKey && e.shiftKey && ['i', 'j', 'c', 's'].includes(e.key.toLowerCase()));

		if (blockedKeys) {
			handleInspectAttempt(e);
		}
	});
</script>