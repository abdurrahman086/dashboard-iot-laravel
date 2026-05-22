const mqtt = require('mqtt');

const BROKER = process.env.MQTT_BROKER || 'mqtt://broker.hivemq.com';
const TOPIC_PREFIX = 'hydroponics/telemetry';
const INTERVAL_MS = parseInt(process.env.INTERVAL || '5000', 10);

const client = mqtt.connect(BROKER);

client.on('connect', () => {
    console.log(`Connected to MQTT broker: ${BROKER}`);
    console.log(`Publishing every ${INTERVAL_MS}ms to ${TOPIC_PREFIX}/{device_id}`);
    console.log('Press Ctrl+C to stop.\n');

    const sensors = [
        { device_id: 1, value: (22 + Math.random() * 6).toFixed(1) },
        { device_id: 2, value: (60 + Math.random() * 20).toFixed(1) },
        { device_id: 3, value: (150 + Math.random() * 50).toFixed(0) },
    ];

    const interval = setInterval(() => {
        sensors.forEach(sensor => {
            sensor.value = sensor.device_id === 1
                ? (22 + Math.random() * 6).toFixed(1)
                : sensor.device_id === 2
                    ? (60 + Math.random() * 20).toFixed(1)
                    : (150 + Math.random() * 50).toFixed(0);

            const topic = `${TOPIC_PREFIX}/${sensor.device_id}`;
            const payload = JSON.stringify({
                device_id: sensor.device_id,
                value: sensor.value
            });

            client.publish(topic, payload, { qos: 1 });
            console.log(`Published: ${topic} → ${payload}`);
        });
    }, INTERVAL_MS);

    client.on('close', () => clearInterval(interval));
});

client.on('error', (err) => {
    console.error('MQTT Error:', err.message);
    process.exit(1);
});
