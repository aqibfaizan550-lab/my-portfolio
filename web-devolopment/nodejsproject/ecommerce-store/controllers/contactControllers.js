const Contact = require('../model/Contact');

exports.submitContact = async (req, res, next) => {
    try {
        const { name, email, subject, message } = req.body;
        
        if (!name || !email || !subject || !message) {
            return res.status(400).json({ success: false, message: 'Tamam fields pur karna lazmi hai.' });
        }

        const newContact = await Contact.create({ name, email, subject, message });
        
        res.status(201).json({ 
            success: true, 
            message: 'Aapka paigham kamiyabi se bhej diya gaya hai!', 
            data: newContact 
        });
    } catch (error) {
        next(error);
    }
};


exports.getContact = async (req, res, next) => {
    try {
        // Sirf database se documents fetch karo
        const contacts = await Contact.find({}).sort({ createdAt: -1 });
        
        res.status(200).json({
            success: true,
            count: contacts.length,
            data: contacts
        });
    } catch (error) {
        next(error);
    }
};