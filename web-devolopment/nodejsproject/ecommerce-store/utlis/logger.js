const { createLogger, format, transports } = require('winston');
const { combine, timestamp, printf, colorize, errors } = format;

const logFormat = printf(({ level, message, stack, timestamp }) => {
    return `${timestamp} [${level}]: ${stack || message}`;
});

const logger = createLogger({
    level: 'info',
    format: combine(
        timestamp({ format: 'MM-DD-YY' }),
        errors({ stack: true }),
        logFormat
    ),
    transports: [
        new transports.File({ filename: 'log/error.log', level: 'error' }),
        new transports.File({ filename: 'logs/combine.log' }),
    ],
});

if (process.env.NODE_ENV !== 'production') {
    logger.add(new transports.Console({
        format: combine(
            colorize(),
            logFormat
        )
    }));
}

module.exports = logger;