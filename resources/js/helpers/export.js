export function downloadFile(data, filename, filetype) {
    let a = document.createElement('a')
	document.body.appendChild(a)
	a.style = 'display: none'

	let blob = new Blob([data], {
		type: filetype,
	})

	let url = window.URL.createObjectURL(blob)
	a.href = url
	a.download = filename
	a.click()
	window.URL.revokeObjectURL(url)

}
