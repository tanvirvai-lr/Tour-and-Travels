document.addEventListener("DOMContentLoaded", function() {
    // Determine base path based on whether we are in a subfolder (e.g., /pac/)
    let inSubfolder = window.location.pathname.includes('/pac/') || window.location.pathname.includes('/packages/');
    let basePath = inSubfolder ? '../' : './';
    
    // Fetch available images
    fetch(basePath + 'get_images.php')
        .then(response => response.json())
        .then(images => {
            if (!images || images.length === 0) return;
            
            let packageBoxes = document.querySelectorAll('.packages .box');
            let usedImages = new Set();
            
            // Step 1: Assign Exact Matches
            packageBoxes.forEach(box => {
                let titleElement = box.querySelector('.content h3');
                if (!titleElement) return;
                
                // Clean up title for matching (e.g., "Cox's Bazar Package" -> "cox's bazar")
                let title = titleElement.innerText.trim().toLowerCase().replace(' package', '').replace(' day trip', '');
                let imgElement = box.querySelector('.image img') || box.querySelector('.image div');
                
                let matchedImage = null;
                for (let i = 0; i < images.length; i++) {
                    let imgName = images[i].split('.').slice(0, -1).join('.').toLowerCase();
                    // Check if image filename contains the package name or vice versa
                    if (imgName === title || imgName.includes(title) || title.includes(imgName)) {
                        matchedImage = images[i];
                        break;
                    }
                }
                
                if (matchedImage) {
                    setImage(box, imgElement, basePath + 'images/' + matchedImage);
                    usedImages.add(matchedImage);
                    box.dataset.hasImage = "true";
                }
            });
            
            // Step 2: Random / Even Assignment for Fallbacks
            // Filter out images already used for exact matches
            let availableImages = images.filter(img => !usedImages.has(img));
            if (availableImages.length === 0) availableImages = images; // Safe fallback if all are used
            
            // Try to prioritize generic images (img-1, pic2, etc.) for random assignment
            let genericImages = availableImages.filter(img => img.startsWith('img-') || img.startsWith('pic'));
            if (genericImages.length === 0) genericImages = availableImages;
            
            let imgIndex = 0;
            packageBoxes.forEach(box => {
                // Skip if already assigned an image via exact match
                if (box.dataset.hasImage === "true") return;
                
                let imgElement = box.querySelector('.image img') || box.querySelector('.image div');
                let randomImage = genericImages[imgIndex % genericImages.length];
                
                setImage(box, imgElement, basePath + 'images/' + randomImage);
                imgIndex++;
            });
        })
        .catch(error => console.error("Error loading dynamic images:", error));
        
    // Helper function to seamlessly replace images or CSS placeholders
    function setImage(box, oldElement, src) {
        if (!oldElement) return;
        
        let newImg = document.createElement('img');
        newImg.src = src;
        newImg.alt = box.querySelector('.content h3') ? box.querySelector('.content h3').innerText : 'Tour Package';
        
        // Ensure standard card layout sizing is maintained
        newImg.style.width = '100%';
        newImg.style.height = '25rem';
        newImg.style.objectFit = 'cover';
        
        // Add subtle hover effect transition dynamically
        newImg.style.transition = 'transform 0.4s ease';
        
        if (oldElement.tagName && oldElement.tagName.toLowerCase() === 'img') {
            oldElement.parentNode.replaceChild(newImg, oldElement);
        } else {
            // It's a div (CSS gradient placeholder), replace it
            oldElement.parentNode.replaceChild(newImg, oldElement);
        }
        
        // Attach hover effect to image container
        let imageContainer = newImg.parentNode;
        imageContainer.style.overflow = 'hidden';
        
        box.addEventListener('mouseenter', () => {
            newImg.style.transform = 'scale(1.1)';
        });
        box.addEventListener('mouseleave', () => {
            newImg.style.transform = 'scale(1)';
        });
    }
});
