#include <iostream>
using namespace std;

/*
* Napisz fukcję, która przyjmuje 2 liczby
* całkowite i zwraca ich iloczyn
*/
int iloczyn(int skladnik_a, int skladnik_b) {
    int wynik = skladnik_a * skladnik_b;
    return wynik;
}

/*
* Napisz fukcję, która przyjmuje liczbę n i zwraca jej wartość bezwzględną. Funkcję nazwij wartBezw()
*/
int wartBezw(int n) {
    if (n < 0) {
        n = n * -1;
    }
    return n;
}

/*
* Napisz fukcję, która przyjmuje liczbe całkowitą n i zwraca jej silnię. (n! = 1 x 2 x 3 x ... x n)
*/
unsigned long long silnia(int n) {
    if (n == 0) {
        return 1;
    }
    unsigned long long wynik = 1;
    for (int i = 1; i <= n; i++) {
        wynik = wynik * i;
    }
    return wynik;
}

int main()
{
    cout << "4 x 8 = " << iloczyn(4, 8) << endl;
    cout << "|-3| = " << wartBezw(-3) << endl;
    cout << "6! = " << silnia(6) << endl;

    return 0;
}