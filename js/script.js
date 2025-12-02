// JavaScript for SQL Injection Demo

document.addEventListener('DOMContentLoaded', function() {
    // Add copy functionality to code blocks
    const codeBlocks = document.querySelectorAll('.code-block');
    
    codeBlocks.forEach(block => {
        // Add a copy button
        const copyButton = document.createElement('button');
        copyButton.innerHTML = '<i class="fas fa-copy"></i> Copy';
        copyButton.className = 'btn-copy';
        copyButton.style.cssText = `
            position: absolute;
            top: 5px;
            right: 5px;
            background: rgba(255, 255, 255, 0.1);
            border: none;
            color: white;
            padding: 5px 10px;
            border-radius: 3px;
            cursor: pointer;
            font-size: 0.8rem;
        `;
        
        // Position relative for code block
        block.style.position = 'relative';
        block.appendChild(copyButton);
        
        // Copy functionality
        copyButton.addEventListener('click', function() {
            const code = block.querySelector('code') ? 
                block.querySelector('code').innerText : block.innerText;
            
            navigator.clipboard.writeText(code).then(() => {
                const originalText = copyButton.innerHTML;
                copyButton.innerHTML = '<i class="fas fa-check"></i> Copied!';
                copyButton.style.background = '#2ecc71';
                
                setTimeout(() => {
                    copyButton.innerHTML = originalText;
                    copyButton.style.background = 'rgba(255, 255, 255, 0.1)';
                }, 2000);
            });
        });
    });
    
    // Add injection payload suggestions to login form
    const loginForm = document.querySelector('form[action="login.php"]');
    if (loginForm) {
        const usernameInput = loginForm.querySelector('input[name="username"]');
        const passwordInput = loginForm.querySelector('input[name="password"]');
        
        if (usernameInput) {
            usernameInput.addEventListener('focus', function() {
                showInjectionSuggestions('username');
            });
        }
        
        if (passwordInput) {
            passwordInput.addEventListener('focus', function() {
                showInjectionSuggestions('password');
            });
        }
    }
    
    // Add injection payload suggestions to search form
    const searchForm = document.querySelector('form[action="search.php"]');
    if (searchForm) {
        const searchInput = searchForm.querySelector('input[name="q"]');
        
        if (searchInput) {
            searchInput.addEventListener('focus', function() {
                showInjectionSuggestions('search');
            });
        }
    }
    
    // Function to show injection suggestions
    function showInjectionSuggestions(type) {
        // Check if suggestions already exist
        if (document.getElementById('injection-suggestions')) {
            return;
        }
        
        const suggestions = document.createElement('div');
        suggestions.id = 'injection-suggestions';
        suggestions.style.cssText = `
            position: fixed;
            bottom: 20px;
            right: 20px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            padding: 15px;
            z-index: 1000;
            max-width: 400px;
            border-left: 4px solid #e74c3c;
        `;
        
        let title = '';
        let content = '';
        
        switch(type) {
            case 'username':
                title = 'SQL Injection Payloads for Username';
                content = `
                    <p><strong>Try these:</strong></p>
                    <ul style="margin-left: 20px; margin-top: 10px;">
                        <li><code>' OR '1'='1</code> - Always true condition</li>
                        <li><code>admin' --</code> - Comment out password check</li>
                        <li><code>' UNION SELECT 1, 'admin', 'admin@test.com', 'pass', NOW() --</code> - Create fake user</li>
                    </ul>
                `;
                break;
            case 'password':
                title = 'Password Field Note';
                content = `
                    <p>With the username injection, any password will work.</p>
                    <p>Try <code>anything</code> or leave it blank.</p>
                `;
                break;
            case 'search':
                title = 'SQL Injection Payloads for Search';
                content = `
                    <p><strong>Try these:</strong></p>
                    <ul style="margin-left: 20px; margin-top: 10px;">
                        <li><code>' OR '1'='1</code> - Show all products</li>
                        <li><code>' UNION SELECT username, password, email, null FROM users --</code> - Extract user data</li>
                        <li><code>' UNION SELECT table_name, null, null, null FROM information_schema.tables --</code> - List database tables</li>
                    </ul>
                `;
                break;
        }
        
        suggestions.innerHTML = `
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                <h4 style="margin: 0; color: #2c3e50;">${title}</h4>
                <button id="close-suggestions" style="background: none; border: none; font-size: 1.2rem; cursor: pointer; color: #7f8c8d;">×</button>
            </div>
            ${content}
            <p style="margin-top: 10px; font-size: 0.9rem; color: #7f8c8d;">
                <i class="fas fa-exclamation-triangle"></i> For educational purposes only
            </p>
        `;
        
        document.body.appendChild(suggestions);
        
        // Close button functionality
        document.getElementById('close-suggestions').addEventListener('click', function() {
            document.body.removeChild(suggestions);
        });
        
        // Auto-close after 15 seconds
        setTimeout(() => {
            if (document.getElementById('injection-suggestions')) {
                document.body.removeChild(suggestions);
            }
        }, 15000);
    }
    
    // Add animation to security check items
    const checkItems = document.querySelectorAll('.check-item');
    checkItems.forEach((item, index) => {
        item.style.animationDelay = `${index * 0.1}s`;
        item.classList.add('animate-fade-in');
    });
    
    // Add CSS for animations
    const style = document.createElement('style');
    style.textContent = `
        .animate-fade-in {
            animation: fadeInRight 0.5s ease-out forwards;
            opacity: 0;
        }
        
        @keyframes fadeInRight {
            from {
                opacity: 0;
                transform: translateX(-20px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
        
        .btn-copy:hover {
            background: rgba(255, 255, 255, 0.2) !important;
        }
    `;
    document.head.appendChild(style);
});