module.exports = {
    flowFile: 'flows.json',
    flowFilePretty: true,
    userDir: __dirname,
    nodesDir: __dirname + '/node_modules',
    credentialSecret: false,
    functionGlobalContext: {},
    logging: {
        console: {
            level: "debug",
            metrics: false,
            audit: false
        }
    },
    exportGlobalContextKeys: false
};
