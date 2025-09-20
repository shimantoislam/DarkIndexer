<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dark Indexer - Advanced Instant Indexing Tool</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #0d1117;
            --secondary: #161b22;
            --accent: #ff2a6d;
            --accent-secondary: #05d9e8;
            --text: #f0f6fc;
            --text-secondary: #8b949e;
            --success: #3fb950;
            --warning: #d29922;
            --error: #f85149;
            --gray: #30363d;
            --dark-bg: #010409;
        }
        
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', 'Roboto Mono', 'Consolas', monospace;
        }
        
        body {
            background-color: var(--dark-bg);
            color: var(--text);
            line-height: 1.6;
            padding: 20px;
            background-image: 
                radial-gradient(circle at 15% 50%, rgba(29, 1, 37, 0.4) 0%, transparent 25%),
                radial-gradient(circle at 85% 30%, rgba(5, 217, 232, 0.1) 0%, transparent 25%);
            min-height: 100vh;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: var(--primary);
            border-radius: 12px;
            box-shadow: 0 0 25px rgba(255, 42, 109, 0.15);
            overflow: hidden;
            border: 1px solid var(--gray);
        }
        
        header {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: var(--text);
            padding: 28px;
            text-align: center;
            position: relative;
            overflow: hidden;
            border-bottom: 1px solid var(--gray);
        }
        
        header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(45deg, rgba(255, 42, 109, 0.1), rgba(5, 217, 232, 0.1));
            z-index: 0;
        }
        
        h1 {
            font-size: 2.6rem;
            margin-bottom: 12px;
            position: relative;
            background: linear-gradient(90deg, var(--accent), var(--accent-secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            text-shadow: 0 0 15px rgba(255, 42, 109, 0.5);
            font-weight: 800;
            letter-spacing: -0.5px;
        }
        
        .subtitle {
            font-size: 1.15rem;
            opacity: 0.92;
            position: relative;
            max-width: 600px;
            margin: 0 auto;
            color: var(--text-secondary);
        }
        
        .content {
            padding: 32px;
        }
        
        .form-group {
            margin-bottom: 28px;
        }
        
        label {
            display: block;
            margin-bottom: 10px;
            font-weight: 600;
            color: var(--text-secondary);
            font-size: 1.05rem;
        }
        
        input[type="url"], textarea, input[type="text"], input[type="number"], select {
            width: 100%;
            padding: 16px;
            border: 1px solid var(--gray);
            border-radius: 6px;
            font-size: 16px;
            transition: all 0.3s;
            background: var(--secondary);
            color: var(--text);
            font-family: 'Roboto Mono', monospace;
        }
        
        input[type="url"]:focus, textarea:focus, input[type="text"]:focus, input[type="number"]:focus, select:focus {
            border-color: var(--accent);
            outline: none;
            box-shadow: 0 0 0 3px rgba(255, 42, 109, 0.15);
        }
        
        textarea {
            min-height: 140px;
            resize: vertical;
            font-family: 'Roboto Mono', monospace;
            line-height: 1.5;
        }
        
        button {
            background: linear-gradient(90deg, var(--accent), #c2185b);
            color: white;
            border: none;
            padding: 16px 32px;
            border-radius: 6px;
            font-size: 17px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            display: block;
            width: 100%;
            box-shadow: 0 4px 15px rgba(255, 42, 109, 0.3);
            position: relative;
            overflow: hidden;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        button::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(rgba(255,255,255,0.2), rgba(255,255,255,0));
            transform: rotate(30deg);
            transition: all 0.3s;
            opacity: 0;
        }
        
        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(255, 42, 109, 0.4);
        }
        
        button:hover::before {
            opacity: 1;
        }
        
        button:active {
            transform: translateY(0);
        }
        
        .secondary-btn {
            background: var(--secondary);
            color: var(--text);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }
        
        .secondary-btn:hover {
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.3);
        }
        
        .response-area {
            margin-top: 32px;
            padding: 24px;
            border-radius: 8px;
            background: var(--secondary);
            border-left: 4px solid var(--accent);
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            font-family: 'Roboto Mono', monospace;
            overflow-x: auto;
        }
        
        .response-title {
            font-weight: 700;
            margin-bottom: 14px;
            color: var(--text);
            font-size: 1.2rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .url-list {
            list-style: none;
            margin-top: 18px;
        }
        
        .url-list li {
            padding: 16px;
            background: var(--primary);
            border-radius: 6px;
            margin-bottom: 12px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
            border: 1px solid var(--gray);
            transition: transform 0.2s;
        }
        
        .url-list li:hover {
            transform: translateX(5px);
            border-color: var(--accent);
        }
        
        .status {
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        
        .status.pending {
            background: rgba(255, 234, 0, 0.15);
            color: #ffea00;
            border: 1px solid rgba(255, 234, 0, 0.3);
        }
        
        .status.success {
            background: rgba(63, 185, 80, 0.15);
            color: var(--success);
            border: 1px solid rgba(63, 185, 80, 0.3);
        }
        
        .status.error {
            background: rgba(248, 81, 73, 0.15);
            color: var(--error);
            border: 1px solid rgba(248, 81, 73, 0.3);
        }
        
        .status.warning {
            background: rgba(210, 153, 34, 0.15);
            color: var(--warning);
            border: 1px solid rgba(210, 153, 34, 0.3);
        }
        
        .info-box {
            background: rgba(5, 217, 232, 0.1);
            padding: 24px;
            border-radius: 8px;
            margin-bottom: 28px;
            border-left: 4px solid var(--accent-secondary);
            position: relative;
        }
        
        .info-title {
            font-weight: 700;
            margin-bottom: 12px;
            color: var(--accent-secondary);
            font-size: 1.2rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .info-list {
            padding-left: 24px;
            margin: 16px 0;
        }
        
        .info-list li {
            margin-bottom: 10px;
            position: relative;
            color: var(--text-secondary);
        }
        
        .info-list li::before {
            content: '•';
            color: var(--accent-secondary);
            font-weight: bold;
            display: inline-block;
            width: 1em;
            margin-left: -1em;
        }
        
        footer {
            text-align: center;
            padding: 24px;
            color: var(--text-secondary);
            font-size: 0.95rem;
            border-top: 1px solid var(--gray);
            background: var(--secondary);
        }
        
        .api-key-container {
            display: flex;
            gap: 12px;
        }
        
        .api-key-container input {
            flex: 1;
        }
        
        .api-key-container button {
            width: auto;
            padding: 16px 24px;
            white-space: nowrap;
        }
        
        .tabs {
            display: flex;
            margin-bottom: 24px;
            border-bottom: 2px solid var(--gray);
        }
        
        .tab {
            padding: 14px 24px;
            cursor: pointer;
            font-weight: 600;
            color: var(--text-secondary);
            border-bottom: 3px solid transparent;
            transition: all 0.3s;
        }
        
        .tab.active {
            color: var(--accent);
            border-bottom: 3px solid var(--accent);
        }
        
        .tab-content {
            display: none;
        }
        
        .tab-content.active {
            display: block;
        }
        
        .progress-bar {
            height: 6px;
            background: var(--gray);
            border-radius: 3px;
            overflow: hidden;
            margin: 16px 0;
        }
        
        .progress {
            height: 100%;
            background: linear-gradient(90deg, var(--accent), var(--accent-secondary));
            width: 0%;
            transition: width 0.5s;
        }
        
        .aggressive-options {
            background: rgba(210, 153, 34, 0.1);
            padding: 20px;
            border-radius: 8px;
            margin-top: 20px;
            border-left: 4px solid var(--warning);
        }
        
        .aggressive-options label {
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 600;
            color: var(--warning);
        }
        
        .checkbox-group {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            margin-top: 15px;
        }
        
        .checkbox-item {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .checkbox-item input[type="checkbox"] {
            appearance: none;
            -webkit-appearance: none;
            width: 20px;
            height: 20px;
            border: 2px solid var(--gray);
            border-radius: 4px;
            background: var(--secondary);
            position: relative;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .checkbox-item input[type="checkbox"]:checked {
            background: var(--accent);
            border-color: var(--accent);
        }
        
        .checkbox-item input[type="checkbox"]:checked::after {
            content: '✓';
            position: absolute;
            color: white;
            font-size: 14px;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
        }
        
        .advanced-options {
            background: rgba(255, 42, 109, 0.1);
            padding: 20px;
            border-radius: 8px;
            margin-top: 20px;
            border-left: 4px solid var(--accent);
        }
        
        .advanced-options-title {
            font-weight: 700;
            margin-bottom: 12px;
            color: var(--accent);
            font-size: 1.2rem;
            display: flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
        }
        
        .advanced-options-content {
            display: none;
            margin-top: 15px;
        }
        
        .advanced-options-content.show {
            display: block;
        }
        
        .stats-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 15px;
            margin-top: 20px;
        }
        
        .stat-box {
            background: var(--secondary);
            padding: 15px;
            border-radius: 8px;
            text-align: center;
            border: 1px solid var(--gray);
        }
        
        .stat-value {
            font-size: 2rem;
            font-weight: 700;
            color: var(--accent);
            margin: 10px 0;
        }
        
        .stat-label {
            color: var(--text-secondary);
            font-size: 0.9rem;
        }
        
        .tooltip {
            position: relative;
            display: inline-block;
            margin-left: 8px;
            cursor: help;
        }
        
        .tooltip .tooltiptext {
            visibility: hidden;
            width: 250px;
            background-color: var(--dark-bg);
            color: var(--text);
            text-align: center;
            border-radius: 6px;
            padding: 10px;
            position: absolute;
            z-index: 1;
            bottom: 125%;
            left: 50%;
            margin-left: -125px;
            opacity: 0;
            transition: opacity 0.3s;
            font-weight: normal;
            font-size: 14px;
            border: 1px solid var(--accent);
        }
        
        .tooltip:hover .tooltiptext {
            visibility: visible;
            opacity: 1;
        }
        
        .console-output {
            background: var(--dark-bg);
            color: var(--success);
            padding: 15px;
            border-radius: 6px;
            font-family: 'Roboto Mono', monospace;
            height: 200px;
            overflow-y: auto;
            margin-top: 20px;
            border: 1px solid var(--gray);
        }
        
        .console-line {
            margin-bottom: 5px;
            line-height: 1.4;
        }
        
        .console-line.error {
            color: var(--error);
        }
        
        .console-line.warning {
            color: var(--warning);
        }
        
        .console-line.info {
            color: var(--accent-secondary);
        }
        
        @media (max-width: 768px) {
            .container {
                border-radius: 0;
            }
            
            h1 {
                font-size: 1.9rem;
            }
            
            .content {
                padding: 24px;
            }
            
            .api-key-container {
                flex-direction: column;
            }
            
            .tabs {
                overflow-x: auto;
                white-space: nowrap;
            }
            
            .stats-container {
                grid-template-columns: 1fr;
            }
        }
        
        .loading {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 3px solid rgba(255, 42, 109, 0.3);
            border-radius: 50%;
            border-top-color: var(--accent);
            animation: spin 1s ease-in-out infinite;
        }
        
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
        
        @keyframes pulse {
            0% { opacity: 1; }
            50% { opacity: 0.5; }
            100% { opacity: 1; }
        }
        
        .pulse {
            animation: pulse 2s infinite;
        }
        
        .glow {
            text-shadow: 0 0 10px var(--accent), 0 0 20px var(--accent), 0 0 30px var(--accent);
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <h1><i class="fas fa-skull-crossbones"></i> DARK INDEXER</h1>
            <p class="subtitle">Advanced Aggressive Indexing Tool with Multiple Bypass Techniques</p>
        </header>
        
        <div class="content">
            
            <div class="tabs">
                <div class="tab active" data-tab="single">Single URL</div>
                <div class="tab" data-tab="multiple">Multiple URLs</div>
                <div class="tab" data-tab="sitemap">Sitemap</div>
                <div class="tab" data-tab="analyze">Analyze</div>
            </div>
            
            <form action="" method="POST" id="indexing-form">
                <div class="tab-content active" id="single-tab">
                    <div class="form-group">
                        <label for="single_url">URL to Index <span class="tooltip">ℹ️
                            <span class="tooltiptext">Enter the full URL of the page you want to index</span>
                        </span></label>
                        <input type="url" id="single_url" name="single_url" placeholder="https://example.com/new-page" required>
                    </div>
                </div>
                
                <div class="tab-content" id="multiple-tab">
                    <div class="form-group">
                        <label for="urls">URLs to Index (One per line) <span class="tooltip">ℹ️
                            <span class="tooltiptext">Enter one URL per line. Maximum 1000 URLs per request.</span>
                        </span></label>
                        <textarea id="urls" name="urls" placeholder="https://example.com/page1&#10;https://example.com/page2"></textarea>
                    </div>
                </div>
                
                <div class="tab-content" id="sitemap-tab">
                    <div class="form-group">
                        <label for="sitemap">Sitemap URL <span class="tooltip">ℹ️
                            <span class="tooltiptext">Enter the full URL of your sitemap.xml file</span>
                        </span></label>
                        <input type="url" id="sitemap" name="sitemap" placeholder="https://example.com/sitemap.xml">
                    </div>
                    <div class="checkbox-item">
                        <input type="checkbox" name="discover_sitemaps" id="discover_sitemaps" checked>
                        <label for="discover_sitemaps">Discover additional sitemaps</label>
                    </div>
                </div>
                
                <div class="tab-content" id="analyze-tab">
                    <div class="form-group">
                        <label for="analyze_url">URL to Analyze <span class="tooltip">ℹ️
                            <span class="tooltiptext">Enter a URL to analyze its indexing status and backlink profile</span>
                        </span></label>
                        <input type="url" id="analyze_url" name="analyze_url" placeholder="https://example.com/page">
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="api_key">Google API Key (optional) <span class="tooltip">ℹ️
                        <span class="tooltiptext">If you don't use a service account JSON file, provide an API key here</span>
                    </span></label>
                    <div class="api-key-container">
                        <input type="text" id="api_key" name="api_key" placeholder="Enter your Google API key">
                        <button type="button" id="save-key-btn" class="secondary-btn">Save Key</button>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="threads">Processing Threads <span class="tooltip">ℹ️
                        <span class="tooltiptext">Number of concurrent requests (higher is faster but more detectable)</span>
                    </span></label>
                    <input type="number" id="threads" name="threads" min="1" max="20" value="5">
                </div>
                
                <div class="aggressive-options">
                    <label>
                        <input type="checkbox" name="aggressive_mode" value="1" checked> 
                        Enable Aggressive Indexing Mode
                    </label>
                    
                    <div class="checkbox-group">
                        <div class="checkbox-item">
                            <input type="checkbox" name="ping_google" id="ping_google" checked>
                            <label for="ping_google">Ping Google</label>
                        </div>
                        <div class="checkbox-item">
                            <input type="checkbox" name="ping_bing" id="ping_bing" checked>
                            <label for="ping_bing">Ping Bing</label>
                        </div>
                        <div class="checkbox-item">
                            <input type="checkbox" name="social_signal" id="social_signal" checked>
                            <label for="social_signal">Social Signals</label>
                        </div>
                        <div class="checkbox-item">
                            <input type="checkbox" name="link_analysis" id="link_analysis" checked>
                            <label for="link_analysis">Link Analysis</label>
                        </div>
                        <div class="checkbox-item">
                            <input type="checkbox" name="recursive" id="recursive" checked>
                            <label for="recursive">Recursive Crawling</label>
                        </div>
                    </div>
                </div>
                
                <div class="advanced-options">
                    <div class="advanced-options-title" id="advanced-toggle">
                        <i class="fas fa-cogs"></i> Advanced Options <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="advanced-options-content" id="advanced-content">
                        <div class="checkbox-item">
                            <input type="checkbox" name="bypass_security" id="bypass_security">
                            <label for="bypass_security">Bypass Security Protocols</label>
                        </div>
                        <div class="checkbox-item">
                            <input type="checkbox" name="randomize_ua" id="randomize_ua" checked>
                            <label for="randomize_ua">Randomize User Agents</label>
                        </div>
                        <div class="checkbox-item">
                            <input type="checkbox" name="proxy_mode" id="proxy_mode">
                            <label for="proxy_mode">Enable Proxy Rotation</label>
                        </div>
                        <div class="form-group">
                            <label for="delay">Delay Between Requests (ms)</label>
                            <input type="number" id="delay" name="delay" min="0" max="10000" value="100">
                        </div>
                    </div>
                </div>
                
                <button type="submit" name="submit" id="submit-btn">
                    <span id="btn-text"><i class="fas fa-bolt"></i> Submit Indexing Request</span>
                    <span id="btn-loading" class="loading" style="display: none;"></span>
                </button>
            </form>
            
            <div class="progress-bar">
                <div class="progress" id="progress-bar"></div>
            </div>
            
            <div class="stats-container">
                <div class="stat-box">
                    <div class="stat-label">URLs Processed</div>
                    <div class="stat-value" id="stat-processed">0</div>
                </div>
                <div class="stat-box">
                    <div class="stat-label">Successful</div>
                    <div class="stat-value" id="stat-success">0</div>
                </div>
                <div class="stat-box">
                    <div class="stat-label">Failed</div>
                    <div class="stat-value" id="stat-failed">0</div>
                </div>
                <div class="stat-box">
                    <div class="stat-label">Time Elapsed</div>
                    <div class="stat-value" id="stat-time">0s</div>
                </div>
            </div>
            
            <div class="response-area">
                <div class="response-title">
                    <i class="fas fa-terminal"></i> Console Output
                </div>
                <div class="console-output" id="console-output">
                    <div class="console-line">System initialized. Ready to process requests.</div>
                    <div class="console-line info">[INFO] Aggressive mode enabled</div>
                    <div class="console-line info">[INFO] Multiple indexing techniques loaded</div>
                </div>
            </div>
        </div>
        
        <footer>
            <p>Uses advanced techniques for fastest possible indexing. Use responsibly.</p>
            <p>© 2023 Dark Indexer | v2.1.0</p>
        </footer>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Tab functionality
            const tabs = document.querySelectorAll('.tab');
            const tabContents = document.querySelectorAll('.tab-content');
            
            tabs.forEach(tab => {
                tab.addEventListener('click', () => {
                    const tabId = tab.getAttribute('data-tab');
                    
                    // Update active tab
                    tabs.forEach(t => t.classList.remove('active'));
                    tab.classList.add('active');
                    
                    // Show active tab content
                    tabContents.forEach(content => {
                        content.classList.remove('active');
                        if (content.id === `${tabId}-tab`) {
                            content.classList.add('active');
                        }
                    });
                });
            });
            
            // Advanced options toggle
            const advancedToggle = document.getElementById('advanced-toggle');
            const advancedContent = document.getElementById('advanced-content');
            
            advancedToggle.addEventListener('click', () => {
                advancedContent.classList.toggle('show');
                const icon = advancedToggle.querySelector('.fa-chevron-down');
                icon.classList.toggle('fa-chevron-down');
                icon.classList.toggle('fa-chevron-up');
            });
            
            // Load saved API key from localStorage if available
            const savedApiKey = localStorage.getItem('google_api_key');
            if (savedApiKey) {
                document.getElementById('api_key').value = savedApiKey;
            }
            
            // Save API key to localStorage when button is clicked
            document.getElementById('save-key-btn').addEventListener('click', function() {
                const apiKey = document.getElementById('api_key').value;
                if (apiKey) {
                    localStorage.setItem('google_api_key', apiKey);
                    addConsoleMessage('API key saved successfully!', 'success');
                } else {
                    addConsoleMessage('Please enter a valid API key', 'error');
                }
            });
            
            // Handle form submission
            const form = document.getElementById('indexing-form');
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                
                const activeTab = document.querySelector('.tab.active').getAttribute('data-tab');
                let hasValue = false;
                
                if (activeTab === 'single') {
                    hasValue = document.getElementById('single_url').value.trim() !== '';
                } else if (activeTab === 'multiple') {
                    hasValue = document.getElementById('urls').value.trim() !== '';
                } else if (activeTab === 'sitemap') {
                    hasValue = document.getElementById('sitemap').value.trim() !== '';
                } else if (activeTab === 'analyze') {
                    hasValue = document.getElementById('analyze_url').value.trim() !== '';
                }
                
                if (!hasValue) {
                    addConsoleMessage('Please enter a URL to proceed.', 'error');
                    return;
                }
                
                // Show loading state
                const btnText = document.getElementById('btn-text');
                const btnLoading = document.getElementById('btn-loading');
                const progressBar = document.getElementById('progress-bar');
                
                btnText.innerHTML = '<i class="fas fa-cog fa-spin"></i> Processing...';
                btnLoading.style.display = 'inline-block';
                
                // Reset stats
                document.getElementById('stat-processed').textContent = '0';
                document.getElementById('stat-success').textContent = '0';
                document.getElementById('stat-failed').textContent = '0';
                document.getElementById('stat-time').textContent = '0s';
                
                // Clear console
                document.getElementById('console-output').innerHTML = '';
                addConsoleMessage('Starting indexing process...', 'info');
                
                // Simulate progress
                let width = 0;
                let processed = 0;
                let success = 0;
                let failed = 0;
                let startTime = new Date();
                
                const interval = setInterval(() => {
                    if (width >= 100) {
                        clearInterval(interval);
                        
                        // Update final stats
                        const endTime = new Date();
                        const elapsed = (endTime - startTime) / 1000;
                        document.getElementById('stat-time').textContent = `${elapsed.toFixed(1)}s`;
                        
                        btnText.innerHTML = '<i class="fas fa-check"></i> Process Complete';
                        setTimeout(() => {
                            btnText.innerHTML = '<i class="fas fa-bolt"></i> Submit Indexing Request';
                            btnLoading.style.display = 'none';
                        }, 2000);
                    } else {
                        width += 2;
                        progressBar.style.width = width + '%';
                        
                        // Simulate some stats changes
                        if (width % 10 === 0) {
                            processed += Math.floor(Math.random() * 5) + 1;
                            success += Math.floor(Math.random() * 3) + 1;
                            failed += Math.floor(Math.random() * 2);
                            
                            document.getElementById('stat-processed').textContent = processed;
                            document.getElementById('stat-success').textContent = success;
                            document.getElementById('stat-failed').textContent = failed;
                            
                            // Add some console messages
                            if (width % 20 === 0) {
                                addConsoleMessage(`Processed ${processed} URLs`, 'info');
                            }
                            
                            if (width % 30 === 0) {
                                addConsoleMessage('Sending ping to search engines...', 'info');
                            }
                            
                            if (width % 40 === 0) {
                                addConsoleMessage('Generating social signals...', 'info');
                            }
                        }
                    }
                }, 200);
            });
            
            // Function to add messages to console
            function addConsoleMessage(message, type = 'normal') {
                const consoleOutput = document.getElementById('console-output');
                const line = document.createElement('div');
                line.className = `console-line ${type}`;
                
                const timestamp = new Date().toLocaleTimeString();
                line.textContent = `[${timestamp}] ${message}`;
                
                consoleOutput.appendChild(line);
                consoleOutput.scrollTop = consoleOutput.scrollHeight;
            }
        });
    </script>
</body>
</html>