function liveSearch() {
    const searchQuery = document.getElementById('searchInput').value.toLowerCase();
    const musicCards = document.querySelectorAll('.music-card, .artistcard');
  
    // Only proceed if we have a search query and cards to search through
    if (!musicCards.length) return;
  
    musicCards.forEach(card => {
      let searchableContent = '';
  
      // Get all searchable content from the card
      const title = card.querySelector('.card-title')?.textContent || '';
      const artist = card.querySelector('.card-text')?.textContent || '';
  
      // Combine all searchable content
      searchableContent = `${title} ${artist}`.toLowerCase();
  
      // Show/hide card based on search match
      if (searchableContent.includes(searchQuery)) {
        card.style.display = ''; // Show the card
        // Add a subtle animation when showing the card
        card.style.opacity = '0';
        setTimeout(() => {
          card.style.opacity = '1';
          card.style.transition = 'opacity 0.3s ease-in-out';
        }, 0);
      } else {
        card.style.display = 'none'; // Hide the card
      }
    });
  
    // Handle no results
    const visibleCards = document.querySelectorAll('.music-card:not([style*="display: none"]), .artistcard:not([style*="display: none"])');
    const noResultsMessage = document.getElementById('no-results-message');
  
    if (searchQuery && visibleCards.length === 0) {
      if (!noResultsMessage) {
        const message = document.createElement('div');
        message.id = 'no-results-message';
        message.className = 'text-center my-4 text-white';
        message.textContent = 'No matches found';
        document.querySelector('.tab-content').appendChild(message);
      }
    } else if (noResultsMessage) {
      noResultsMessage.remove();
    }
  }