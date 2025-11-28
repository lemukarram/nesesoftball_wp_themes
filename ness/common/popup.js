/*
 * Modernized popup.js
 * * Purpose: 
 * 1. Replaces legacy window.open with a responsive Modal/Lightbox.
 * 2. Self-contained: Injects its own HTML and CSS into the DOM.
 * 3. Works with the modernized player-popup.php
 */

(function() {
    // Define the CSS styles for the modal
    const modalStyles = `
        .ness-modal-overlay {
            display: none;
            position: fixed;
            z-index: 10000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: hidden;
            background-color: rgba(0,0,0,0.6);
            backdrop-filter: blur(2px);
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
        }

        .ness-modal-content {
            background-color: #fefefe;
            margin: 3% auto;
            padding: 0;
            border: 1px solid #888;
            border-radius: 8px;
            width: 95%;
            max-width: 800px;
            height: 90vh; /* Responsive height */
            position: relative;
            box-shadow: 0 10px 25px rgba(0,0,0,0.25);
            display: flex;
            flex-direction: column;
            animation: nessFadeIn 0.3s;
        }

        @keyframes nessFadeIn {
            from {opacity: 0; transform: translateY(-20px);}
            to {opacity: 1; transform: translateY(0);}
        }

        .ness-modal-header {
            padding: 12px 15px;
            background: #588157; /* Your Theme Color */
            color: white;
            border-radius: 8px 8px 0 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .ness-modal-title {
            margin: 0;
            font-size: 1.1rem;
            font-weight: 600;
        }

        .ness-modal-close {
            color: white;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
            line-height: 20px;
            transition: color 0.2s;
        }

        .ness-modal-close:hover {
            color: #d1e7dd;
        }

        .ness-modal-body {
            flex: 1;
            overflow: hidden;
            background: #fff;
            border-radius: 0 0 8px 8px;
            position: relative;
        }

        .ness-modal-iframe {
            width: 100%;
            height: 100%;
            border: none;
            display: block;
            opacity: 0; /* Hidden initially for fade-in */
            transition: opacity 0.3s ease-in;
        }
        
        /* Loading Spinner Container */
        .ness-modal-loader {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            display: flex;
            flex-direction: column;
            align-items: center;
            color: #588157;
            font-weight: bold;
            z-index: 10;
        }

        /* Spinner Animation */
        .ness-spinner {
            width: 40px;
            height: 40px;
            border: 4px solid #f3f3f3;
            border-top: 4px solid #588157;
            border-radius: 50%;
            margin-bottom: 10px;
            animation: nessSpin 1s linear infinite;
        }

        @keyframes nessSpin {
            0% { transform: translate(-50%, -50%) rotate(0deg); }
            100% { transform: translate(-50%, -50%) rotate(360deg); }
        }
        
        /* Reset transform for keyframes since parent centers it */
        @keyframes nessSpin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
    `;

    // Define the HTML structure
    const modalHTML = `
        <div id="ness-player-modal" class="ness-modal-overlay">
            <div class="ness-modal-content">
                <div class="ness-modal-header">
                    <h3 class="ness-modal-title">Player Details</h3>
                    <span class="ness-modal-close" onclick="closeNessPopup()">&times;</span>
                </div>
                <div class="ness-modal-body">
                    <div class="ness-modal-loader">
                        <div class="ness-spinner"></div>
                        <div>Loading...</div>
                    </div>
                    <iframe id="ness-player-iframe" class="ness-modal-iframe" src=""></iframe>
                </div>
            </div>
        </div>
    `;

    // Helper to inject styles
    function injectStyles() {
        if (!document.getElementById('ness-modal-css')) {
            const styleSheet = document.createElement("style");
            styleSheet.id = "ness-modal-css";
            styleSheet.innerText = modalStyles;
            document.head.appendChild(styleSheet);
        }
    }

    // Helper to inject HTML
    function injectHTML() {
        if (!document.getElementById('ness-player-modal')) {
            const div = document.createElement("div");
            div.innerHTML = modalHTML;
            document.body.appendChild(div);
            
            // Close modal when clicking outside contents
            const modal = document.getElementById("ness-player-modal");
            window.addEventListener('click', function(event) {
                if (event.target == modal) {
                    closeNessPopup();
                }
            });
        }
    }

    // Initialize (safe to run on load)
    document.addEventListener('DOMContentLoaded', function() {
        injectStyles();
        injectHTML();
    });

    // Fallback: If script runs after DOMContentLoaded (e.g. AJAX loaded content)
    if (document.readyState === "complete" || document.readyState === "interactive") {
        injectStyles();
        injectHTML();
    }

})();

// --- Global Functions (Exposed to Window) ---

/**
 * Main function called by your existing PHP links:
 * href="javascript:popup(123, '..')"
 */
function popup(id, base) {
    // Default base if undefined
    if (!base) base = "..";
    
    // Ensure elements exist (just in case)
    if (!document.getElementById('ness-player-modal')) {
        console.warn('Ness Modal: DOM elements missing, retrying injection...');
        return; 
    }

    // Construct URL
    var url = base + "/common/player-popup.php?id=" + id;
    
    var modal = document.getElementById("ness-player-modal");
    var iframe = document.getElementById("ness-player-iframe");
    var loader = document.querySelector(".ness-modal-loader");
    
    // 1. Show Modal
    modal.style.display = "block";
    
    // 2. Reset State (Show Loader, Hide Iframe)
    if (loader) loader.style.display = "flex";
    iframe.style.opacity = "0";
    
    // 3. Load Content
    iframe.src = url;
    
    // 4. When content is ready, swap them
    iframe.onload = function() {
        if (loader) loader.style.display = "none";
        iframe.style.opacity = "1";
    };
}

function closeNessPopup() {
    var modal = document.getElementById("ness-player-modal");
    var iframe = document.getElementById("ness-player-iframe");
    
    if (modal) {
        modal.style.display = "none";
        // Clear src to stop memory leaks or lingering state
        if (iframe) iframe.src = ""; 
    }
}