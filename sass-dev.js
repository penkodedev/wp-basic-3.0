'use strict';

const { spawn } = require('node:child_process');
const path = require('node:path');
const fs = require('node:fs');
const browserSync = require('browser-sync').create();
const config = require('./package.json').sassdev || {};
const sassCli = path.join(__dirname, 'node_modules', 'sass', 'sass.js');
const proxyUrl = new URL(config.proxy || 'http://localhost');
const certDirectory = path.join(
	process.env.APPDATA || '',
	'Local',
	'run',
	'router',
	'nginx',
	'certs'
);
const siteCertificate = path.join(certDirectory, `${proxyUrl.hostname}.crt`);
const siteKey = path.join(certDirectory, `${proxyUrl.hostname}.key`);
const browserSyncHttps = fs.existsSync(siteCertificate) && fs.existsSync(siteKey)
	? {
		cert: siteCertificate,
		key: siteKey,
	}
	: undefined;
const sassProcess = spawn(
	process.execPath,
	[sassCli, '--watch', 'scss/main.scss:style.css'],
	{
		cwd: __dirname,
		stdio: 'inherit',
	}
);

let shuttingDown = false;

function stop(exitCode) {
	if (shuttingDown) {
		return;
	}

	shuttingDown = true;
	browserSync.exit();

	if (sassProcess.exitCode === null) {
		sassProcess.once('exit', () => process.exit(exitCode));
		sassProcess.kill();
	} else {
		process.exit(exitCode);
	}
}

sassProcess.on('error', (error) => {
	console.error('Unable to start Dart Sass:', error.message);
	stop(1);
});

sassProcess.on('exit', (code) => {
	if (!shuttingDown) {
		stop(code || 0);
	}
});

browserSync.init(
	{
		proxy: {
			target: config.proxy || 'http://localhost',
			proxyOptions: {
				secure: false,
			},
		},
		files: ['style.css'],
		port: config.port || 4000,
		https: browserSyncHttps,
		open: false,
		notify: false,
		ghostMode: false,
		ui: false,
	},
	(error) => {
		if (error) {
			console.error('Unable to start BrowserSync:', error.message);
			stop(1);
			return;
		}

		console.log(`\nKeep ${config.proxy || 'http://localhost'} open; BrowserSync is serving its client on port ${config.port || 4000}.\n`);
	}
);

process.on('SIGINT', () => stop(0));
process.on('SIGTERM', () => stop(0));
