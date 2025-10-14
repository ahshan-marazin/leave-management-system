/**
 * Sri Lankan NIC Validator - JavaScript Implementation
 * Based on the official Sri Lankan NIC calculation standard
 * Supports both old format (9 digits + V/X) and new format (12 digits)
 */

class SriLankanNICValidator {
    constructor() {
        // Number of dates in months (Sri Lankan NIC standard - always 29 for February)
        this.totalDates = [31, 29, 31, 30, 31, 30, 31, 31, 30, 31, 30, 31];
        
        // Names of Months
        this.months = ["January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December"];
    }

    /**
     * Validate Sri Lankan NIC number
     * @param {string} nic - The NIC number to validate
     * @returns {object|false} - Validation result or false if invalid
     */
    validate(nic) {
        // Remove any spaces and convert to uppercase
        nic = nic.toString().trim().toUpperCase();

        // Validate old format: 9 digits + V/X (e.g., 991733574V)
        const oldFormatMatch = nic.match(/^(\d{9})[VX]$/);
        if (oldFormatMatch) {
            return this.validateOldFormat(oldFormatMatch[1], nic);
        }

        // Validate new format: 12 digits (e.g., 199917303574)
        const newFormatMatch = nic.match(/^(\d{12})$/);
        if (newFormatMatch) {
            return this.validateNewFormat(newFormatMatch[1]);
        }

        return false;
    }

    /**
     * Validate old format NIC (9 digits + V/X)
     * @param {string} digits - The 9 digits
     * @param {string} originalNic - Original NIC with V/X
     * @returns {object|false} - Validation result
     */
    validateOldFormat(digits, originalNic = '') {
        if (digits.length !== 9) {
            return false;
        }

        // Extract year, day and serial
        const year = parseInt(digits.substring(0, 2));
        let dayOfYear = parseInt(digits.substring(2, 5));
        const serial = parseInt(digits.substring(5, 3));

        // Validate serial number (should not be 000)
        if (serial === 0) {
            return false;
        }

        // Determine full year (Sri Lankan NIC system started in 1968)
        // Years 68-99 = 1968-1999, Years 00-67 = 2000-2067
        let fullYear;
        if (year >= 68) {
            fullYear = 1900 + year;
        } else {
            fullYear = 2000 + year;
        }

        // Validate year range
        const currentYear = new Date().getFullYear();
        if (fullYear < 1968 || fullYear > currentYear) {
            return false;
        }

        // Validate day of year and determine gender
        let gender = "Male";
        let actualDay = dayOfYear;

        if (dayOfYear > 500) {
            // Female (subtract 500 to get actual day)
            actualDay = dayOfYear - 500;
            gender = "Female";
        }

        // Validate actual day of year (1-366)
        if (actualDay > 366 || actualDay < 1) {
            return false;
        }

        // Calculate birth date using Sri Lankan NIC algorithm
        const birthDateResult = this.calculateBirthDate(fullYear, actualDay);
        if (!birthDateResult) {
            return false;
        }

        // Calculate age
        const birthDate = new Date(fullYear, birthDateResult.month - 1, birthDateResult.day);
        const today = new Date();
        const age = Math.floor((today - birthDate) / (365.25 * 24 * 60 * 60 * 1000));

        // Minimum age validation (16 years)
        if (age < 16) {
            return false;
        }

        // Check for fake patterns
        if (this.isFakePattern(originalNic)) {
            return false;
        }

        return {
            valid: true,
            format: 'old',
            year: fullYear,
            dayOfYear: actualDay,
            gender: gender.toLowerCase(),
            serial: serial,
            birthDate: `${fullYear}-${String(birthDateResult.month).padStart(2, '0')}-${String(birthDateResult.day).padStart(2, '0')}`,
            formattedBirthDate: `${fullYear}/${birthDateResult.monthName}/${birthDateResult.day}`,
            age: age
        };
    }

    /**
     * Validate new format NIC (12 digits)
     * @param {string} digits - The 12 digits
     * @returns {object|false} - Validation result
     */
    validateNewFormat(digits) {
        if (digits.length !== 12) {
            return false;
        }

        // Extract year, day and serial
        const year = parseInt(digits.substring(0, 4));
        let dayOfYear = parseInt(digits.substring(4, 7));
        const serial = parseInt(digits.substring(7, 3));

        // Validate serial number (should not be 000)
        if (serial === 0) {
            return false;
        }

        // Validate year (Sri Lankan NIC system started in 1968)
        const currentYear = new Date().getFullYear();
        if (year < 1968 || year > currentYear) {
            return false;
        }

        // Validate day of year and determine gender
        let gender = "Male";
        let actualDay = dayOfYear;

        if (dayOfYear >= 501 && dayOfYear <= 866) {
            // Female (subtract 500 to get actual day)
            actualDay = dayOfYear - 500;
            gender = "Female";
        } else if (dayOfYear >= 1 && dayOfYear <= 366) {
            // Male
            gender = "Male";
        } else {
            return false;
        }

        // Validate actual day of year (1-366)
        if (actualDay > 366 || actualDay < 1) {
            return false;
        }

        // Calculate birth date using Sri Lankan NIC algorithm
        const birthDateResult = this.calculateBirthDate(year, actualDay);
        if (!birthDateResult) {
            return false;
        }

        // Calculate age
        const birthDate = new Date(year, birthDateResult.month - 1, birthDateResult.day);
        const today = new Date();
        const age = Math.floor((today - birthDate) / (365.25 * 24 * 60 * 60 * 1000));

        // Minimum age validation (16 years)
        if (age < 16) {
            return false;
        }

        return {
            valid: true,
            format: 'new',
            year: year,
            dayOfYear: actualDay,
            gender: gender.toLowerCase(),
            serial: serial,
            birthDate: `${year}-${String(birthDateResult.month).padStart(2, '0')}-${String(birthDateResult.day).padStart(2, '0')}`,
            formattedBirthDate: `${year}/${birthDateResult.monthName}/${birthDateResult.day}`,
            age: age
        };
    }

    /**
     * Calculate birth date using Sri Lankan NIC algorithm
     * @param {number} year - Full year
     * @param {number} dayOfYear - Day of year (1-366)
     * @returns {object|false} - Birth date result
     */
    calculateBirthDate(year, dayOfYear) {
        let total = 0;
        
        for (let i = 0; i < this.totalDates.length; i++) {
            total += this.totalDates[i];
            
            if (dayOfYear <= total) {
                const month = i + 1;
                const day = dayOfYear - (total - this.totalDates[i]);
                
                // Validate the calculated date
                if (day < 1 || day > this.totalDates[i]) {
                    return false;
                }

                // Special handling for February 29th in non-leap years
                if (month === 2 && day === 29 && !this.isLeapYear(year)) {
                    return false;
                }

                return {
                    month: month,
                    day: day,
                    monthName: this.months[i]
                };
            }
        }
        
        return false;
    }

    /**
     * Check if a year is a leap year
     * @param {number} year - Year to check
     * @returns {boolean} - True if leap year
     */
    isLeapYear(year) {
        return ((year % 4 === 0) && (year % 100 !== 0)) || (year % 400 === 0);
    }

    /**
     * Check for fake NIC patterns
     * @param {string} nic - NIC to check
     * @returns {boolean} - True if fake pattern detected
     */
    isFakePattern(nic) {
        // Check for obviously fake patterns
        const fakePatterns = [
            /^12345\d{4}[VX]$/i,    // Sequential starting with 12345
            /^123\d{6}[VX]$/i,      // Sequential starting with 123
            /^00\d{7}[VX]$/i,       // Starting with 00
            /^0{3,}\d+[VX]$/i       // Multiple leading zeros
        ];

        return fakePatterns.some(pattern => pattern.test(nic));
    }

    /**
     * Get birth date from NIC
     * @param {string} nic - NIC number
     * @returns {string|false} - Birth date in YYYY-MM-DD format
     */
    getBirthDate(nic) {
        const result = this.validate(nic);
        return result ? result.birthDate : false;
    }

    /**
     * Get gender from NIC
     * @param {string} nic - NIC number
     * @returns {string|false} - Gender (male/female)
     */
    getGender(nic) {
        const result = this.validate(nic);
        return result ? result.gender : false;
    }

    /**
     * Get age from NIC
     * @param {string} nic - NIC number
     * @returns {number|false} - Age in years
     */
    getAge(nic) {
        const result = this.validate(nic);
        return result ? result.age : false;
    }
}

// Example usage and DOM integration
document.addEventListener('DOMContentLoaded', function() {
    const nicValidator = new SriLankanNICValidator();

    // Function to validate and display NIC information
    window.validateNIC = function(nicInput) {
        const nic = typeof nicInput === 'string' ? nicInput : document.getElementById('nic')?.value;
        
        if (!nic) {
            console.error('Please provide a NIC number');
            return false;
        }

        const result = nicValidator.validate(nic);
        
        if (result) {
            console.log('✅ Valid NIC:', nic);
            console.log('Birth Date:', result.birthDate);
            console.log('Formatted:', result.formattedBirthDate);
            console.log('Gender:', result.gender);
            console.log('Age:', result.age);
            return result;
        } else {
            console.log('❌ Invalid NIC:', nic);
            return false;
        }
    };

    // Auto-validate NIC on input change (if NIC input field exists)
    const nicInput = document.getElementById('nic');
    if (nicInput) {
        nicInput.addEventListener('blur', function() {
            const nic = this.value.trim();
            if (nic.length >= 10) {
                const result = nicValidator.validate(nic);
                
                // Update DOB and gender fields if they exist
                const dobField = document.getElementById('dob');
                const genderField = document.getElementById('gender');
                
                if (result) {
                    if (dobField) dobField.value = result.birthDate;
                    if (genderField) genderField.value = result.gender;
                    
                    // Clear error messages
                    const nicError = document.getElementById('nic_error');
                    if (nicError) nicError.textContent = '';
                    
                    // Show success message
                    console.log('NIC validated successfully');
                } else {
                    // Show error message
                    const nicError = document.getElementById('nic_error');
                    if (nicError) nicError.textContent = 'Invalid NIC number';
                }
            }
        });
    }

    // Make validator globally available
    window.SriLankanNICValidator = SriLankanNICValidator;
    window.nicValidator = nicValidator;
});

// Export for module systems
if (typeof module !== 'undefined' && module.exports) {
    module.exports = SriLankanNICValidator;
}