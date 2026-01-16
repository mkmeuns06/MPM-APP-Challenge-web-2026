import React, { useState } from 'react';

// Search component with configurable sizes (sm, md, lg)
// Default current appearance corresponds to size "lg".
const Search = ({ onSearch, placeholder = "Rechercher...", className = "", size = 'lg' }) => {
  const [searchTerm, setSearchTerm] = useState('');
  
  const handleSubmit = (e) => {
    e.preventDefault();
    onSearch(searchTerm);
  };
  
  const handleClear = () => {
    setSearchTerm('');
    onSearch('');
  };

  // Base styles shared across sizes
  const inputBase = 'text-volcanic_stone placeholder-storm_gray/60 bg-white border focus:outline-none focus:ring-4 focus:ring-lava/20 focus:border-lava transition-all';

  // Size specific classes for the input
  const inputSizes = {
    lg: 'w-full pl-12 pr-12 py-3 rounded-[1.25rem] border-storm_gray/30',
    md: 'w-full pl-12 pr-12 py-2.5 rounded-[1.25rem] border-storm_gray/30',
    // Small size specs (width, height, padding, radius, border, background)
    sm: 'w-[17.3125rem] h-[2.5625rem] pl-[3.5rem] pr-14 rounded-[1.25rem] border-storm_gray/30 bg-white',
  };

  // Icon sizes/positions per size to align with paddings
  const iconClasses = {
    lg: 'left-4 h-5 w-5',
    md: 'left-4 h-5 w-5',
    sm: 'left-4 h-4 w-4',
  };

  const clearBtnPos = {
    lg: 'right-4',
    md: 'right-4',
    sm: 'right-4',
  };

  const submitBtnPos = {
    lg: 'right-2 p-2',
    md: 'right-2 p-2',
    sm: 'right-5 p-1',
  };

  const submitIconSize = {
    lg: 'h-4 w-4',
    md: 'h-4 w-4',
    sm: 'h-3 w-3',
  };

  // Wrapper display per size: sm needs inline-block so the absolute button anchors to the input box only
  const wrapperDisplay = {
    lg: 'relative',
    md: 'relative',
    sm: 'relative inline-block',
  };

  return (
    <form onSubmit={handleSubmit} className={`relative ${className}`}>
      <div className={`${wrapperDisplay[size]}`}>
        <input
          type="text"
          value={searchTerm}
          onChange={(e) => setSearchTerm(e.target.value)}
          placeholder={placeholder}
          className={`${inputBase} ${inputSizes[size]}`}
        />
        
        {/* Search Icon */}
        <div className={`absolute top-1/2 -translate-y-1/2 text-storm_gray ${iconClasses[size]}`}>
          <svg xmlns="http://www.w3.org/2000/svg" className="inherit h-full w-full" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
          </svg>
        </div>
        
        {/* Clear/Submit Button */}
        {searchTerm ? (
          <button
            type="button"
            onClick={handleClear}
            className={`absolute top-1/2 -translate-y-1/2 text-storm_gray hover:text-volcanic_stone transition-colors ${clearBtnPos[size]}`}
          >
            <svg xmlns="http://www.w3.org/2000/svg" className="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M6 18L18 6M6 6l12 12" />
            </svg>
          </button>
        ) : (
          <button
            type="submit"
            className={`absolute top-1/2 -translate-y-1/2 bg-lava text-white rounded-full hover:opacity-90 transition-colors ${submitBtnPos[size]}`}
          >
            <svg xmlns="http://www.w3.org/2000/svg" className={`${submitIconSize[size]}`} fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M14 5l7 7m0 0l-7 7m7-7H3" />
            </svg>
          </button>
        )}
      </div>
    </form>
  );
};

export default Search;