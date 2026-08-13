<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FlashFix FAQ Data Visualizer</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-dark: #0f172a;
            --bg-card: rgba(30, 41, 59, 0.7);
            --bg-card-hover: rgba(51, 65, 85, 0.8);
            --border-color: rgba(255, 255, 255, 0.1);
            --accent-primary: #6366f1;
            --accent-gradient: linear-gradient(135deg, #6366f1 0%, #a855f7 50%, #ec4899 100%);
            --accent-cyan: #06b6d4;
            --accent-green: #10b981;
            --text-main: #f8fafc;
            --text-muted: #94a3b8;
            --text-dim: #64748b;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            background-color: var(--bg-dark);
            color: var(--text-main);
            min-height: 100vh;
            padding: 2rem 1.5rem;
            background-image: 
                radial-gradient(at 10% 10%, rgba(99, 102, 241, 0.15) 0px, transparent 50%),
                radial-gradient(at 90% 90%, rgba(236, 72, 153, 0.12) 0px, transparent 50%);
            background-attachment: fixed;
        }

        .container {
            max-width: 1320px;
            margin: 0 auto;
        }

        /* Header */
        header {
            margin-bottom: 2.5rem;
        }

        .header-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
            margin-bottom: 1rem;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .brand-icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background: var(--accent-gradient);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            box-shadow: 0 8px 20px rgba(99, 102, 241, 0.3);
        }

        h1 {
            font-size: 1.8rem;
            font-weight: 800;
            background: linear-gradient(135deg, #ffffff 0%, #cbd5e1 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .badge-count {
            background: rgba(99, 102, 241, 0.2);
            color: #818cf8;
            border: 1px solid rgba(99, 102, 241, 0.3);
            padding: 0.4rem 0.9rem;
            border-radius: 999px;
            font-size: 0.875rem;
            font-weight: 700;
        }

        .header-actions {
            display: flex;
            gap: 0.75rem;
        }

        .btn {
            background: var(--bg-card);
            color: var(--text-main);
            border: 1px solid var(--border-color);
            padding: 0.6rem 1.2rem;
            border-radius: 10px;
            font-family: inherit;
            font-size: 0.9rem;
            font-weight: 600;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.2s ease;
            backdrop-filter: blur(10px);
        }

        .btn:hover {
            background: var(--bg-card-hover);
            border-color: rgba(255, 255, 255, 0.2);
            transform: translateY(-1px);
        }

        .btn-primary {
            background: var(--accent-gradient);
            border: none;
            color: #fff;
            box-shadow: 0 4px 15px rgba(99, 102, 241, 0.3);
        }

        .btn-primary:hover {
            opacity: 0.95;
            box-shadow: 0 6px 20px rgba(99, 102, 241, 0.4);
        }

        /* Controls Section */
        .controls {
            display: flex;
            flex-direction: column;
            gap: 1.25rem;
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            padding: 1.25rem;
            border-radius: 16px;
            backdrop-filter: blur(12px);
            margin-bottom: 2rem;
        }

        .search-box {
            position: relative;
            width: 100%;
        }

        .search-box input {
            width: 100%;
            background: rgba(15, 23, 42, 0.6);
            border: 1px solid var(--border-color);
            color: var(--text-main);
            padding: 0.85rem 1rem 0.85rem 2.8rem;
            border-radius: 12px;
            font-size: 0.95rem;
            font-family: inherit;
            outline: none;
            transition: all 0.2s ease;
        }

        .search-box input:focus {
            border-color: var(--accent-primary);
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.2);
        }

        .search-icon {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-dim);
            pointer-events: none;
        }

        /* Category Tabs */
        .category-tabs {
            display: flex;
            gap: 0.5rem;
            overflow-x: auto;
            padding-bottom: 0.25rem;
            scrollbar-width: none;
        }

        .category-tabs::-webkit-scrollbar {
            display: none;
        }

        .tab-btn {
            background: rgba(15, 23, 42, 0.4);
            border: 1px solid var(--border-color);
            color: var(--text-muted);
            padding: 0.5rem 1rem;
            border-radius: 8px;
            font-size: 0.85rem;
            font-weight: 600;
            white-space: nowrap;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .tab-btn:hover {
            color: var(--text-main);
            background: rgba(255, 255, 255, 0.05);
        }

        .tab-btn.active {
            background: var(--accent-primary);
            color: #ffffff;
            border-color: var(--accent-primary);
            box-shadow: 0 4px 12px rgba(99, 102, 241, 0.3);
        }

        /* Grid Layout */
        .cards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(380px, 1fr));
            gap: 1.5rem;
        }

        /* FAQ Card */
        .faq-card {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 16px;
            padding: 1.5rem;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            backdrop-filter: blur(12px);
            transition: all 0.25 ease;
            position: relative;
            overflow: hidden;
        }

        .faq-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 3px;
            background: var(--accent-gradient);
            opacity: 0;
            transition: opacity 0.2s ease;
        }

        .faq-card:hover {
            transform: translateY(-3px);
            border-color: rgba(255, 255, 255, 0.2);
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.3);
        }

        .faq-card:hover::before {
            opacity: 1;
        }

        .card-header {
            margin-bottom: 1.25rem;
        }

        .category-tag {
            display: inline-block;
            font-size: 0.725rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            padding: 0.25rem 0.6rem;
            border-radius: 6px;
            margin-bottom: 0.75rem;
        }

        .tag-iphone { background: rgba(236, 72, 153, 0.15); color: #f472b6; border: 1px solid rgba(236, 72, 153, 0.3); }
        .tag-samsung { background: rgba(59, 130, 246, 0.15); color: #60a5fa; border: 1px solid rgba(59, 130, 246, 0.3); }
        .tag-pixel { background: rgba(16, 185, 129, 0.15); color: #34d399; border: 1px solid rgba(16, 185, 129, 0.3); }
        .tag-moto { background: rgba(245, 158, 11, 0.15); color: #fbbf24; border: 1px solid rgba(245, 158, 11, 0.3); }
        .tag-ipad { background: rgba(168, 85, 247, 0.15); color: #c084fc; border: 1px solid rgba(168, 85, 247, 0.3); }
        .tag-other { background: rgba(148, 163, 184, 0.15); color: #cbd5e1; border: 1px solid rgba(148, 163, 184, 0.3); }

        .question-title {
            font-size: 1.1rem;
            font-weight: 700;
            color: #ffffff;
            line-height: 1.4;
        }

        /* Services Grid inside Card */
        .services-list {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
            margin-bottom: 1.25rem;
            background: rgba(15, 23, 42, 0.5);
            padding: 0.85rem;
            border-radius: 12px;
            border: 1px solid rgba(255, 255, 255, 0.05);
            max-height: 240px;
            overflow-y: auto;
        }

        .services-list::-webkit-scrollbar {
            width: 4px;
        }
        .services-list::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.2);
            border-radius: 4px;
        }

        .service-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 0.875rem;
            padding: 0.35rem 0.5rem;
            border-radius: 6px;
            transition: background 0.15s ease;
        }

        .service-item:hover {
            background: rgba(255, 255, 255, 0.04);
        }

        .service-name {
            color: var(--text-muted);
            font-weight: 500;
        }

        .service-price {
            font-weight: 700;
            color: #38bdf8;
            background: rgba(56, 189, 248, 0.1);
            padding: 0.2rem 0.55rem;
            border-radius: 6px;
            font-size: 0.825rem;
        }

        .price-free {
            color: #4ade80;
            background: rgba(74, 222, 128, 0.1);
        }

        .card-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            pt-0.75rem;
            border-top: 1px solid rgba(255, 255, 255, 0.05);
        }

        .copy-btn {
            background: transparent;
            border: 1px solid var(--border-color);
            color: var(--text-muted);
            padding: 0.4rem 0.8rem;
            border-radius: 8px;
            font-size: 0.8rem;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 0.4rem;
            transition: all 0.2s ease;
        }

        .copy-btn:hover {
            color: var(--text-main);
            background: rgba(255, 255, 255, 0.1);
        }

        .copied {
            color: #4ade80 !important;
            border-color: #4ade80 !important;
        }

        /* Toast notification */
        .toast {
            position: fixed;
            bottom: 2rem;
            right: 2rem;
            background: #10b981;
            color: #fff;
            padding: 0.8rem 1.4rem;
            border-radius: 12px;
            font-weight: 600;
            box-shadow: 0 10px 25px rgba(16, 185, 129, 0.4);
            transform: translateY(100px);
            opacity: 0;
            transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            z-index: 1000;
        }

        .toast.show {
            transform: translateY(0);
            opacity: 1;
        }

        /* Empty state */
        .no-results {
            text-align: center;
            grid-column: 1 / -1;
            padding: 4rem 2rem;
            color: var(--text-muted);
        }

        .no-results h3 {
            font-size: 1.25rem;
            margin-bottom: 0.5rem;
            color: var(--text-main);
        }
    </style>
</head>
<body>

<div class="container">
    <!-- Header -->
    <header>
        <div class="header-top">
            <div class="brand">
                <div class="brand-icon">⚡</div>
                <div>
                    <h1>FlashFix FAQ Visualizer</h1>
                    <p style="color: var(--text-muted); font-size: 0.875rem;">Parsed repair pricing data ready for GHL export</p>
                </div>
            </div>
            <div class="header-actions">
                <span class="badge-count" id="totalCount">0 FAQs</span>
                <button class="btn btn-primary" onclick="copyAllJson()">📋 Copy JSON</button>
            </div>
        </div>
    </header>

    <!-- Controls -->
    <div class="controls">
        <div class="search-box">
            <svg class="search-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
            <input type="text" id="searchInput" placeholder="Search by model (e.g. iPhone 15, iPad Pro, PS5, Screen price)..." oninput="filterFaqs()">
        </div>

        <div class="category-tabs" id="categoryTabs">
            <button class="tab-btn active" onclick="setCategory('all', this)">All Models</button>
            <button class="tab-btn" onclick="setCategory('iphone', this)">iPhones</button>
            <button class="tab-btn" onclick="setCategory('samsung', this)">Samsung</button>
            <button class="tab-btn" onclick="setCategory('pixel', this)">Google Pixel</button>
            <button class="tab-btn" onclick="setCategory('moto', this)">Moto & Android</button>
            <button class="tab-btn" onclick="setCategory('ipad', this)">iPads & Tablets</button>
            <button class="tab-btn" onclick="setCategory('console', this)">Consoles & PCs</button>
        </div>
    </div>

    <!-- Cards Grid -->
    <div class="cards-grid" id="cardsGrid">
        <!-- Rendered dynamically -->
    </div>
</div>

<div class="toast" id="toast">Copied to clipboard!</div>

<script>
    let faqsData = [];
    let currentCategory = 'all';

    async function loadFaqs() {
        try {
            const response = await fetch('./faqs.json');
            faqsData = await response.json();
            document.getElementById('totalCount').innerText = `${faqsData.length} FAQs Loaded`;
            renderFaqs();
        } catch (err) {
            console.error('Error loading faqs.json:', err);
            document.getElementById('cardsGrid').innerHTML = `
                <div class="no-results">
                    <h3>Failed to load faqs.json</h3>
                    <p>Make sure faqs.json exists in the same directory.</p>
                </div>`;
        }
    }

    function getCategory(modelName) {
        const lower = modelName.toLowerCase();
        if (lower.includes('iphone')) return 'iphone';
        if (lower.includes('samsung')) return 'samsung';
        if (lower.includes('pixel')) return 'pixel';
        if (lower.includes('ipad')) return 'ipad';
        if (lower.includes('moto') || lower.includes('android') || lower.includes('lg')) return 'moto';
        if (lower.includes('console') || lower.includes('playstation') || lower.includes('xbox') || lower.includes('nintendo') || lower.includes('computer') || lower.includes('tablet')) return 'console';
        return 'other';
    }

    function getTagClass(category) {
        switch(category) {
            case 'iphone': return 'tag-iphone';
            case 'samsung': return 'tag-samsung';
            case 'pixel': return 'tag-pixel';
            case 'moto': return 'tag-moto';
            case 'ipad': return 'tag-ipad';
            default: return 'tag-other';
        }
    }

    function parseAnswerLines(answerText) {
        return answerText.split('\n').map(line => {
            const parts = line.split(': ');
            return {
                service: parts[0] || '',
                price: parts[1] || ''
            };
        });
    }

    function renderFaqs() {
        const grid = document.getElementById('cardsGrid');
        const search = document.getElementById('searchInput').value.toLowerCase();

        const filtered = faqsData.filter(item => {
            const cat = getCategory(item.question);
            const matchesCategory = (currentCategory === 'all') || (cat === currentCategory);
            const matchesSearch = item.question.toLowerCase().includes(search) || item.answer.toLowerCase().includes(search);
            return matchesCategory && matchesSearch;
        });

        if (filtered.length === 0) {
            grid.innerHTML = `
                <div class="no-results">
                    <h3>No matching FAQs found</h3>
                    <p>Try refining your search term or select a different category filter.</p>
                </div>`;
            return;
        }

        grid.innerHTML = filtered.map((item, index) => {
            const category = getCategory(item.question);
            const tagClass = getTagClass(category);
            const services = parseAnswerLines(item.answer);

            const servicesHtml = services.map(s => {
                const isFree = s.price.toLowerCase().includes('free');
                return `
                    <div class="service-item">
                        <span class="service-name">${escapeHtml(s.service)}</span>
                        <span class="service-price ${isFree ? 'price-free' : ''}">${escapeHtml(s.price)}</span>
                    </div>`;
            }).join('');

            return `
                <div class="faq-card">
                    <div>
                        <div class="card-header">
                            <span class="category-tag ${tagClass}">${category.toUpperCase()}</span>
                            <div class="question-title">${escapeHtml(item.question)}</div>
                        </div>
                        <div class="services-list">
                            ${servicesHtml}
                        </div>
                    </div>
                    <div class="card-footer">
                        <button class="copy-btn" data-question="${escapeHtml(item.question)}" data-answer="${escapeHtml(item.answer)}" onclick="copyCardData(this)">
                            <span>📋 Copy Q&A</span>
                        </button>
                    </div>
                </div>`;
        }).join('');
    }

    function setCategory(cat, btn) {
        currentCategory = cat;
        document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        renderFaqs();
    }

    function filterFaqs() {
        renderFaqs();
    }

    function copyCardData(btn) {
        const question = btn.dataset.question;
        const answer = btn.dataset.answer;
        const text = `Question: ${question}\nAnswer:\n${answer}`;
        navigator.clipboard.writeText(text).then(() => {
            btn.classList.add('copied');
            btn.innerHTML = '<span>✓ Copied!</span>';
            setTimeout(() => {
                btn.classList.remove('copied');
                btn.innerHTML = '<span>📋 Copy Q&A</span>';
            }, 2000);
        });
    }

    function copyAllJson() {
        navigator.clipboard.writeText(JSON.stringify(faqsData, null, 2)).then(() => {
            showToast('Full faqs.json copied to clipboard!');
        });
    }

    function showToast(msg) {
        const toast = document.getElementById('toast');
        toast.innerText = msg;
        toast.classList.add('show');
        setTimeout(() => toast.classList.remove('show'), 2500);
    }

    function escapeHtml(text) {
        return text
            .replace(/&/g, "&amp;")
            .replace(/</g, "&lt;")
            .replace(/>/g, "&gt;")
            .replace(/"/g, "&quot;")
            .replace(/'/g, "&#039;");
    }

    // Initial load
    loadFaqs();
</script>
</body>
</html>
