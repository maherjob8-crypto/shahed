document.addEventListener('DOMContentLoaded', function() {
    // console.log('شات بوت SmartBook يبدأ التشغيل');
    
    // العناصر
    const toggleBtn = document.getElementById('chatbot-toggle');
    const chatWindow = document.getElementById('chatbot-window');
    const closeBtn = document.getElementById('chatbot-close');
    const sendBtn = document.getElementById('chatbot-send');
    const chatInput = document.getElementById('chatbot-input');
    const chatMessages = document.getElementById('chatbot-messages');
    
    // حالة الشات
    let isChatOpen = false;
    
    //  فتح/إغلاق الشات 
    toggleBtn.addEventListener('click', function() {
        isChatOpen = !isChatOpen;
        chatWindow.style.display = isChatOpen ? 'flex' : 'none';
        if (isChatOpen) {
            chatInput.focus();
            if (chatMessages.children.length === 0) {
                showWelcomeMessage();
            }
        }
    });
    
    closeBtn.addEventListener('click', function() {
        isChatOpen = false;
        chatWindow.style.display = 'none';
    });
    
    // . إرسال رسالة
    sendBtn.addEventListener('click', sendMessage);
    chatInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') sendMessage();
    });
    
    async function sendMessage() {
        const message = chatInput.value.trim();
        if (!message) return;
        
        addMessage(message, 'user');
        chatInput.value = '';
        showTypingIndicator();
        
        try {
            const response = await getBotResponse(message);
            removeTypingIndicator();
            addMessage(response, 'bot');
        } catch (error) {
            console.error('خطأ:', error);
            removeTypingIndicator();
            addMessage('حدث خطأ في الاتصال', 'bot');
        }
    }
    
    //. ردود البوت 
    async function getBotResponse(userMessage) {
        const msg = userMessage.toLowerCase();
        
        // قائمة المدن السورية
        const cities = [
            'حلب', 'دمشق', 'حمص', 'حماة', 
            'اللاذقية', 'طرطوس', 'إدلب', 
            'درعا', 'السويداء', 'الرقة',
            'دير الزور', 'الحسكة', 'القامشلي'
        ];
        
        // البحث عن رحلات مدينة
        for (const city of cities) {
            if (msg.includes(city.toLowerCase()) && 
                (msg.includes('رحلات') || msg.includes('رحلة'))) {
                
                try {
                    const response = await fetch(`api/search-trips.php?city=${encodeURIComponent(city)}`);
                    const data = await response.json();
                    
                    if (data.status === 'success' && data.trips && data.trips.length > 0) {
                        let reply = `<strong>رحلات من ${city}:</strong><br><br>`;
                        
                        data.trips.slice(0, 5).forEach((trip, index) => {
                            reply += `<strong>${index + 1}. ${trip.to_city || 'مدينة'}</strong><br>`;
                            if (trip.departure_time) {
                                reply +=  `  الوقت: ${trip.departure_time.substring(0, 5)}`;
                                if (trip.arrival_time) {
                                    reply += ` - ${trip.arrival_time.substring(0, 5)}`;
                                }
                                reply += `<br>`;
                            }
                            if (trip.price) {
                                reply +=   ` السعر: ${parseInt(trip.price).toLocaleString('ar-SY')} ليرة<br>`;
                            }
                            if (trip.bus_company) {
                                reply +=  `  الشركة: ${trip.bus_company}<br>`;
                            }
                            reply += `<br>`;
                        });
                        
                        reply += `<em>${data.trips.length} رحلة متاحة</em><br>`;
                        reply += `<a href="search.php?from_city=${city}">عرض جميع الرحلات</a>`;
                        return reply;
                    }
                } catch (error) {
                    // إذا فشل الاتصال
                }
                
                // رد مخزن
                return getCityFallback(city);
            }
        }
        
        // أسعار الرحلات
        if ((msg.includes('سعر') || msg.includes('كم')) && 
            (msg.includes('إلى') || msg.includes('من'))) {
            
            const prices = {
                'دمشق حلب': `<strong>أسعار دمشق - حلب:</strong><br>• 25,000 ليرة (سراج الأهلية)<br>• 20,000 ليرة (الشركة السورية)<br><a href="booking.php?from=دمشق&to=حلب">احجز الآن</a>`,
                'دمشق اللاذقية': `<strong>أسعار دمشق - اللاذقية:</strong><br>• 18,000 ليرة<br>• 22,000 ليرة (فاخر)<br><a href="booking.php?from=دمشق&to=اللاذقية">احجز الآن</a>`,
                'حمص حماة': `<strong>أسعار حمص - حماة:</strong><br>• 15,000 ليرة (عادي)<br>• 18,000 ليرة (فاخر)<br><a href="booking.php?from=حمص&to=حماة">احجز الآن</a>`,
                'حلب حمص': `<strong>أسعار حلب - حمص:</strong><br>• 15,000 ليرة<br>• 20,000 ليرة (فاخر)<br><a href="booking.php?from=حلب&to=حمص">احجز الآن</a>`
            };
            
            for (const [route, response] of Object.entries(prices)) {
                const [from, to] = route.split(' ');
                if (msg.includes(from.toLowerCase()) && msg.includes(to.toLowerCase())) {
                    return response;
                }
            }
        }
        
        // ردود عامة
        if (msg.includes('مرحبا') || msg.includes('اهلا')) {
            return `<strong>أهلاً بك في SmartBook</strong><br>أنا مساعد لحجز الباصات. اسألني عن رحلات أي مدينة سورية.`;
        }
        
        if (msg.includes('بحث') || msg.includes('أبحث')) {
            return ` للبحث عن الرحلات، اذهب إلى <a href="search.php">صفحة البحث</a>`;
        }
        
        if (msg.includes('حجز') || msg.includes('احجز')) {
            return ` للحجز أو إدارة حجوزاتك، اذهب إلى <a href="booking.php">صفحة الحجوزات</a>`;
        }
        
        if (msg.includes('مساعدة') || msg.includes('ساعد')) {
            return ` يمكنني مساعدتك في:<br>• معلومات عن الرحلات<br>• الأسعار<br>• التوجيه للصفحات<br>اسألني عن أي مدينة سورية`;
        }
        
        if (msg.includes('شكرا') || msg.includes('مشكور')) {
            return ` العفو، سعيد بمساعدتك`;
        }
        
        // رد افتراضي
        return ` اسألني عن:<br>• "رحلات من [مدينة]"<br>• "سعر [مدينة] [مدينة]"<br>• أو زر <a href="search.php">صفحة البحث</a>`;
    }
    
    // ========== 4. ردود مخزنة للمدن ==========
    function getCityFallback(city) {
        const fallbackData = {
            'حلب': `<strong>رحلات من حلب:</strong><br><br>
                    1. دمشق - 07:00 - 25,000 ليرة<br>
                    2. اللاذقية - 09:00 - 15,000 ليرة<br>
                    3. حمص - 10:00 - 15,000 ليرة<br>
                    4. حماة - 08:00 - 15,000 ليرة<br>
                    5. إدلب - 08:30 - 8,000 ليرة<br><br>
                    <a href="search.php?from_city=حلب">عرض التفاصيل</a>`,
            
            'دمشق': `<strong>رحلات من دمشق:</strong><br><br>
                      1. حلب - 06:00 - 25,000 ليرة<br>
                      2. اللاذقية - 08:00 - 18,000 ليرة<br>
                      3. حمص - 07:00 - 12,000 ليرة<br>
                      4. حماة - 09:00 - 15,000 ليرة<br>
                      5. طرطوس - 09:00 - 20,000 ليرة<br>
                      6. درعا - 07:30 - 8,000 ليرة<br>
                      7. السويداء - 10:00 - 9,000 ليرة<br><br>
                      <a href="search.php?from_city=دمشق">عرض جميع الرحلات</a>`,
            
            'حمص': `<strong>رحلات من حمص:</strong><br><br>
                    1. دمشق - 09:00 - 12,000 ليرة<br>
                    2. حلب - 08:00 - 15,000 ليرة<br>
                    3. حماة - 10:00 - 15,000 ليرة<br>
                    4. اللاذقية - 11:00 - 16,000 ليرة<br>
                    5. إدلب - 10:00 - 12,000 ليرة<br><br>
                    <a href="search.php?from_city=حمص">عرض التفاصيل</a>`,
            
            'حماة': `<strong>رحلات من حماة:</strong><br><br>
                      1. دمشق - 07:30 - 15,000 ليرة<br>
                      2. حمص - 12:00 - 15,000 ليرة<br>
                      3. حلب - 09:00 - 15,000 ليرة<br>
                      4. اللاذقية - 11:00 - 17,000 ليرة<br><br>
                      <a href="search.php?from_city=حماة">عرض التفاصيل</a>`,
            
            'اللاذقية': `<strong>رحلات من اللاذقية:</strong><br><br>
                          1. دمشق - 08:00 - 18,000 ليرة<br>
                          2. حلب - 09:30 - 15,000 ليرة<br>
                          3. طرطوس - 11:00 - 8,000 ليرة<br>
                          4. حمص - 10:00 - 16,000 ليرة<br><br>
                          <a href="search.php?from_city=اللاذقية">عرض التفاصيل</a>`,
            
            'طرطوس': `<strong>رحلات من طرطوس:</strong><br><br>
                       1. دمشق - 08:00 - 20,000 ليرة<br>
                       2. اللاذقية - 13:00 - 8,000 ليرة<br><br>
                       <a href="search.php?from_city=طرطوس">عرض التفاصيل</a>`,
            
            'إدلب': `<strong>رحلات من إدلب:</strong><br><br>
                      1. حلب - 08:00 - 8,000 ليرة<br>
                      2. دمشق - 09:00 - 14,000 ليرة<br>
                      3. حمص - 10:00 - 12,000 ليرة<br><br>
                      <a href="search.php?from_city=إدلب">عرض التفاصيل</a>`,
            
            'درعا': `<strong>رحلات من درعا:</strong><br><br>
                      دمشق - 07:00 - 8,000 ليرة<br><br>
                      <a href="search.php?from_city=درعا">عرض التفاصيل</a>`,
            
            'السويداء': `<strong>رحلات من السويداء:</strong><br><br>
                          دمشق - 10:00 - 9,000 ليرة<br><br>
                          <a href="search.php?from_city=السويداء">عرض التفاصيل</a>`,
            
            'الرقة': `<strong>رحلات من الرقة:</strong><br><br>
                       حلب - 09:00 - 20,000 ليرة<br><br>
                       <a href="search.php?from_city=الرقة">عرض التفاصيل</a>`,
            
            'دير الزور': `<strong>رحلات من دير الزور:</strong><br><br>
                           حلب - 07:00 - 22,000 ليرة<br><br>
                           <a href="search.php?from_city=دير الزور">عرض التفاصيل</a>`,
            
            'الحسكة': `<strong>رحلات من الحسكة:</strong><br><br>
                        القامشلي - 08:00 - 5,000 ليرة<br><br>
                        <a href="search.php?from_city=الحسكة">عرض التفاصيل</a>`,
            
            'القامشلي': `<strong>رحلات من القامشلي:</strong><br><br>
                          الحسكة - 08:00 - 5,000 ليرة<br><br>
                          <a href="search.php?from_city=القامشلي">عرض التفاصيل</a>`
        };
        
        return fallbackData[city] || ` ابحث عن رحلات في <a href="search.php">صفحة البحث</a>`;
    }
    
    // دوال المساعدة
    function addMessage(text, sender) {
        const messageDiv = document.createElement('div');
        messageDiv.className = `message ${sender}-message`;
        messageDiv.innerHTML = text;
        chatMessages.appendChild(messageDiv);
        chatMessages.scrollTop = chatMessages.scrollHeight;
    }
    
    function showTypingIndicator() {
        const typingDiv = document.createElement('div');
        typingDiv.className = 'message bot-message';
        typingDiv.id = 'typing-indicator';
        typingDiv.innerHTML = '<em>جاري البحث...</em>';
        chatMessages.appendChild(typingDiv);
        chatMessages.scrollTop = chatMessages.scrollHeight;
    }
    
    function removeTypingIndicator() {
        const typing = document.getElementById('typing-indicator');
        if (typing) typing.remove();
    }
    
    function showWelcomeMessage() {
        const welcomeMsg = `<strong>أهلاً بك في SmartBook</strong><br><br>
                            أنا مساعد لحجز الباصات في سوريا.<br>
                            يمكنني إخبارك عن الرحلات والأسعار بين المدن السورية.<br><br>
                            <strong>جرب تسألني:</strong><br>
                            "رحلات من دمشق"<br>
                            "كم سعر تذكرة من حلب لحمص"<br>
                            "رحلات من اللاذقية"`;
        addMessage(welcomeMsg, 'bot');
    }
    
    // ========== 6. إغلاق بالنقر خارج النافذة ==========
    document.addEventListener('click', function(event) {
        if (isChatOpen && !chatWindow.contains(event.target) && !toggleBtn.contains(event.target)) {
            isChatOpen = false;
            chatWindow.style.display = 'none';
        }
    });
    
    console.log('شات بوت SmartBook ');
});