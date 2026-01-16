import React from 'react';

const Input = ({ 
  label, 
  type = 'text', 
  placeholder, 
  value, 
  onChange, 
  error, 
  required = false,
  disabled = false,
  name,
  icon = null,
  className = ''
}) => {
  return (
    <div className={`w-full ${className}`}>
      {label && (
        <label className="block text-sm font-medium text-storm_gray mb-2">
          {label}
          {required && <span className="text-lava ml-1">*</span>}
        </label>
      )}
      <div className="relative">
        {icon && (
          <div className="absolute left-3 top-1/2 -translate-y-1/2 text-storm_gray">
            {icon}
          </div>
        )}
        <input
          type={type}
          name={name}
          placeholder={placeholder}
          value={value}
          onChange={onChange}
          disabled={disabled}
          required={required}
          className={`
            w-full px-4 py-2.5 rounded-[1.25rem] border 
            ${icon ? 'pl-10' : 'pl-4'}
            ${error ? 'border-red-500' : 'border-storm_gray/30'}
            ${disabled ? 'bg-gray-100 cursor-not-allowed' : 'bg-white'}
            placeholder-storm_gray/60 text-volcanic_stone
            focus:outline-none focus:ring-2 focus:ring-lava focus:border-lava
            transition-all duration-200
          `}
        />
      </div>
      {error && (
        <p className="mt-1 text-sm text-red-500">{error}</p>
      )}
    </div>
  );
};

export default Input;